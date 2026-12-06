<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\QuestionReport;
use App\Models\QuestionSubmission;
use App\Models\Subject;
use App\Models\TestResult;
use App\Models\User;
use App\Services\StudyStats;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Regression tests for the issues found in the December 2026 QA audit. */
class QaFixesTest extends TestCase
{
    use DatabaseTransactions;

    private function user(array $attrs = []): User
    {
        static $n = 0;
        $n++;

        return User::create($attrs + ['name' => "QA User $n", 'email' => "qa-fix-$n-" . uniqid() . '@example.test', 'password' => 'secret-pass-1'])->fresh();
    }

    /** Opens a practice session or timed test like a browser and returns [token, question ids]. */
    private function startSitting(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match('/sittingToken: "([^"]+)"/', $html, $token);
        preg_match('/questions: (\[.*?\]),\n/s', $html, $questions);

        return [$token[1], array_column(json_decode($questions[1], true), 'id')];
    }

    private function correctAnswers(array $ids): array
    {
        return Question::whereIn('id', $ids)->pluck('correct_answer', 'id')->all();
    }

    private function backdateSittings(int $seconds): void
    {
        $sittings = session('sittings', []);
        foreach ($sittings as &$s) {
            $s['at'] -= $seconds;
        }
        session(['sittings' => $sittings]);
    }

    // ---------- Authentication ----------

    public function test_login_page_shows_no_credentials(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('admin123')->assertDontSee('password123');
    }

    public function test_suspended_message_only_after_correct_password(): void
    {
        $u = $this->user(['status' => 'Suspended']);
        $this->post('/login', ['email' => $u->email, 'password' => 'wrong-pass-9'])->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->post('/login', ['email' => $u->email, 'password' => 'secret-pass-1'])->assertSessionHasErrors(['email' => 'This account has been suspended.']);
        $this->assertGuest();
    }

    public function test_password_policy(): void
    {
        foreach (['123456', '12345678', 'abcdefgh', 'short1'] as $i => $weak) {
            $this->post('/register', ['name' => 'X', 'email' => "weak$i-" . uniqid() . '@example.test', 'password' => $weak])->assertSessionHasErrors('password');
        }
        $this->post('/register', ['name' => 'X', 'email' => 'ok-' . uniqid() . '@example.test', 'password' => 'goodpass1'])->assertSessionHasNoErrors();
    }

    public function test_password_reset_rotates_remember_token_and_kills_other_links(): void
    {
        $u = $this->user();
        $u->forceFill(['remember_token' => 'old-remember-token'])->save();
        foreach (['tok-a', 'tok-b'] as $t) {
            DB::table('password_reset_tokens')->insert(['user_id' => $u->id, 'token_hash' => hash('sha256', $t), 'expires_at' => now()->addMinutes(10), 'created_at' => now()]);
        }
        $this->post('/reset-password', ['token' => 'tok-a', 'password' => 'brand-new-1'])->assertRedirect(route('password.reset'));
        $this->assertNotSame('old-remember-token', $u->fresh()->remember_token);
        $this->from('/reset-password')->post('/reset-password', ['token' => 'tok-b', 'password' => 'another-new-1'])->assertSessionHasErrors('password');
    }

    public function test_changing_email_needs_current_password_but_name_does_not(): void
    {
        $u = $this->user();
        $old = $u->email;
        $new = 'new-' . $old;
        $this->actingAs($u)->put('/dashboard/profile', ['name' => 'Renamed', 'email' => $old])->assertSessionHasNoErrors();
        $this->assertSame('Renamed', $u->fresh()->name);

        $this->actingAs($u)->put('/dashboard/profile', ['name' => 'Renamed', 'email' => $new])->assertSessionHasErrors('current_password');
        $this->actingAs($u)->put('/dashboard/profile', ['name' => 'Renamed', 'email' => $new, 'current_password' => 'nope'])->assertSessionHasErrors('current_password');
        $this->assertSame($old, $u->fresh()->email);
        $this->actingAs($u)->put('/dashboard/profile', ['name' => 'Renamed', 'email' => $new, 'current_password' => 'secret-pass-1'])->assertSessionHasNoErrors();
        $this->assertSame($new, $u->fresh()->email);
    }

    public function test_account_deletion_needs_password_and_keeps_payments(): void
    {
        $u = $this->user();
        $payment = Payment::create(['user_id' => $u->id, 'customer_name' => $u->name, 'plan' => 'Pro Monthly', 'amount' => 799, 'status' => 'Paid']);

        $this->actingAs($u)->delete('/dashboard/settings/account')->assertSessionHasErrors('password');
        $this->actingAs($u)->delete('/dashboard/settings/account', ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertNotNull(User::find($u->id));

        $this->actingAs($u)->delete('/dashboard/settings/account', ['password' => 'secret-pass-1'])->assertRedirect(route('home'));
        $this->assertNull(User::find($u->id));
        $payment->refresh();
        $this->assertNull($payment->user_id);
        $this->assertSame($u->name, $payment->customer_name);
    }

    public function test_last_admin_cannot_delete_their_account(): void
    {
        $admin = $this->user(['role' => 'Admin']);
        User::where('role', 'Admin')->where('id', '!=', $admin->id)->update(['role' => 'Member']);
        $this->actingAs($admin)->delete('/dashboard/settings/account', ['password' => 'secret-pass-1'])->assertSessionHasErrors('password');
        $this->assertNotNull(User::find($admin->id));
    }

    // ---------- Scoring, leaderboard, streak ----------

    public function test_submit_requires_a_server_issued_sitting_and_only_once(): void
    {
        $q = Question::approved()->firstOrFail();
        $this->postJson('/tests/submit', ['questionIds' => [$q->id], 'answers' => [$q->id => $q->correct_answer]])->assertStatus(422);
        $this->postJson('/tests/submit', ['sittingToken' => 'made-up', 'answers' => []])->assertStatus(410);

        [$token, $ids] = $this->startSitting('/practice/session?category=english&count=5');
        $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertCreated();
        $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertStatus(410);
    }

    public function test_answers_for_questions_outside_the_sitting_are_ignored(): void
    {
        [$token, $ids] = $this->startSitting('/practice/session?category=english&count=3');
        $others = Question::approved()->whereNotIn('id', $ids)->take(50)->get();
        $answers = $this->correctAnswers($ids) + $others->pluck('correct_answer', 'id')->all();
        $r = $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $answers])->assertCreated();
        $result = TestResult::findOrFail($r->json('id'));
        $this->assertSame([3, 3], [$result->total_questions, $result->correct]);
        $this->assertSame($result->total_questions, $result->correct + $result->incorrect + $result->skipped);
    }

    public function test_practice_and_instant_submissions_are_unranked_and_earn_no_xp(): void
    {
        $u = $this->user();
        $this->actingAs($u);

        [$token, $ids] = $this->startSitting('/practice/session?category=english&count=10');
        $r = $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertCreated();
        $this->assertFalse(TestResult::find($r->json('id'))->ranked);

        $test = PracticeTest::where('kind', 'Mock')->firstOrFail();
        [$token, $ids] = $this->startSitting("/tests/{$test->slug}/take");
        $r = $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertCreated();
        $this->assertFalse(TestResult::find($r->json('id'))->ranked, 'A timed test finished faster than humanly possible must not rank');

        $this->assertSame(0, $u->fresh()->xp);
        $this->assertSame([], collect(StudyStats::leaderboard('allTime', null))->where('username', StudyStats::username($u->name))->all());
    }

    public function test_timed_test_at_a_real_pace_ranks_and_earns_xp(): void
    {
        $u = $this->user();
        $this->actingAs($u);
        $test = PracticeTest::where('kind', 'Mock')->firstOrFail();
        [$token, $ids] = $this->startSitting("/tests/{$test->slug}/take");
        $this->backdateSittings(count($ids) * 30);

        $r = $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertCreated();
        $result = TestResult::findOrFail($r->json('id'));
        $this->assertTrue($result->ranked);
        $this->assertSame($test->id, $result->test_id);
        $this->assertGreaterThanOrEqual(count($ids) * 30, $result->time_taken_seconds);
        $this->assertSame(count($ids) * 2, $u->fresh()->xp);
    }

    public function test_unapproved_questions_are_not_scored(): void
    {
        [$token, $ids] = $this->startSitting('/practice/session?category=english&count=4');
        Question::whereKey($ids[0])->update(['status' => 'Rejected']);
        $r = $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => $this->correctAnswers($ids)])->assertCreated();
        $this->assertSame(3, TestResult::find($r->json('id'))->total_questions);
    }

    public function test_daily_streak(): void
    {
        $u = $this->user();
        $this->actingAs($u);
        [$token] = $this->startSitting('/practice/session?count=2');
        $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => []])->assertCreated();
        $this->assertSame(1, $u->fresh()->currentStreak());

        $u->forceFill(['streak' => 3, 'last_active_on' => now()->subDay()->toDateString()])->save();
        [$token] = $this->startSitting('/practice/session?count=2');
        $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => []])->assertCreated();
        $this->assertSame(4, $u->fresh()->currentStreak());

        // Same day again: no double count. A missed day breaks the streak.
        [$token] = $this->startSitting('/practice/session?count=2');
        $this->postJson('/tests/submit', ['sittingToken' => $token, 'answers' => []])->assertCreated();
        $this->assertSame(4, $u->fresh()->currentStreak());
        $u->forceFill(['last_active_on' => now()->subDays(3)->toDateString()])->save();
        $this->assertSame(0, $u->fresh()->currentStreak());
    }

    // ---------- Bookmarks & reports ----------

    public function test_only_live_questions_can_be_bookmarked_and_saved_list_hides_unpublished(): void
    {
        $u = $this->user();
        $live = Question::approved()->firstOrFail();
        $pending = $live->replicate()->fill(['status' => 'Pending', 'text' => 'QA pending ' . uniqid()]);
        $pending->save();

        $this->actingAs($u)->postJson("/bookmarks/{$pending->id}")->assertNotFound();
        $this->actingAs($u)->postJson("/bookmarks/{$live->id}")->assertOk()->assertJson(['bookmarked' => true]);
        $live->update(['status' => 'Needs Revision']);
        $this->actingAs($u)->get('/dashboard/saved')->assertOk()->assertDontSee(e($live->text), false);
        $this->actingAs($u)->postJson("/bookmarks/{$live->id}")->assertOk()->assertJson(['bookmarked' => false]); // removing still works
    }

    public function test_report_button_creates_one_report_per_person_and_staff_can_act_on_it(): void
    {
        $q = Question::approved()->firstOrFail();
        $this->postJson("/questions/{$q->id}/report", ['reason' => 'nonsense'])->assertStatus(422);
        $this->postJson("/questions/{$q->id}/report", ['reason' => 'wrong-answer', 'details' => 'Should be B'])->assertCreated();
        $this->postJson("/questions/{$q->id}/report", ['reason' => 'typo'])->assertCreated();
        $this->assertSame(1, QuestionReport::where('question_id', $q->id)->where('status', 'Open')->count());

        $member = $this->user();
        $this->actingAs($member)->postJson("/questions/{$q->id}/report", ['reason' => 'outdated'])->assertCreated();
        $this->assertSame(2, QuestionReport::where('question_id', $q->id)->count());

        $this->actingAs($member)->get('/admin/reported-questions')->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->flushSession(); // switching users in one test: start a fresh session like a real second browser
        $mod = $this->user(['role' => 'Moderator']);
        $this->actingAs($mod)->get('/admin/reported-questions')->assertOk()->assertSee(e($q->text), false);

        $report = QuestionReport::where('question_id', $q->id)->firstOrFail();
        $this->actingAs($mod)->patch("/admin/reported-questions/{$report->id}", ['status' => 'Resolved', 'unpublish' => 1]);
        $this->assertSame('Needs Revision', $q->fresh()->status);
        $this->assertSame(0, QuestionReport::where('question_id', $q->id)->where('status', 'Open')->count());
        $this->postJson("/questions/{$q->id}/report", ['reason' => 'typo'])->assertNotFound(); // no longer live
    }

    // ---------- Roles & admin ----------

    public function test_moderators_get_the_review_queues_only(): void
    {
        $mod = $this->user(['role' => 'Moderator']);
        $this->post('/login', ['email' => $mod->email, 'password' => 'secret-pass-1'])->assertRedirect(route('admin.review'));
        foreach (['/admin/review', '/admin/submissions', '/admin/reported-questions'] as $url) {
            $this->actingAs($mod)->get($url)->assertOk()->assertDontSee('Site Settings');
        }
        foreach (['/admin', '/admin/questions', '/admin/users', '/admin/settings', '/admin/payments'] as $url) {
            $this->actingAs($mod)->get($url)->assertForbidden();
        }
    }

    public function test_submission_publishes_one_question_that_follows_the_review_status(): void
    {
        $admin = $this->user(['role' => 'Admin']);
        $s = QuestionSubmission::create(['question' => 'QA submission ' . uniqid() . '?', 'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd',
            'correct_answer' => 'A', 'explanation' => 'e', 'category' => Category::first()->name, 'subject' => 'QA', 'difficulty' => 'Easy',
            'source' => 'QA', 'year' => 2025, 'status' => 'Pending', 'submitted_by_id' => $this->user()->id, 'submitted_at' => now()]);

        foreach (['Approved' => 'Approved', 'Rejected' => 'Rejected', 'Needs Revision' => 'Needs Revision', 'Approved ' => 'Approved'] as $action => $expected) {
            $this->actingAs($admin)->patch("/admin/submissions/{$s->id}", ['status' => trim($action)]);
            $questions = Question::where('text', $s->question)->get();
            $this->assertCount(1, $questions);
            $this->assertSame($expected, $questions->first()->status);
        }
        $this->assertSame($questions->first()->id, $s->fresh()->question_id);
    }

    public function test_topics_are_unique_and_renames_carry_their_questions(): void
    {
        $admin = $this->user(['role' => 'Admin']);
        $topic = Subject::whereHas('category', fn ($q) => $q->where('slug', 'english'))->where('slug', 'synonyms')->firstOrFail();
        $count = $topic->questions()->count();

        $this->actingAs($admin)->post('/admin/subjects', ['category_id' => $topic->category_id, 'name' => 'Another', 'slug' => 'synonyms'])->assertSessionHasErrors('slug');
        $this->actingAs($admin)->post('/admin/subjects', ['category_id' => $topic->category_id, 'name' => 'Synonyms', 'slug' => 'other'])->assertSessionHasErrors('name');

        $this->actingAs($admin)->put("/admin/subjects/{$topic->id}", ['category_id' => $topic->category_id, 'name' => 'Synonym Words', 'slug' => 'synonyms'])->assertSessionHasNoErrors();
        $this->assertSame($count, $topic->fresh()->questions()->count());
        $this->get('/mcqs/english/synonyms')->assertOk()->assertSee('Synonym Words MCQs');

        $this->actingAs($admin)->delete("/admin/subjects/{$topic->id}");
        $this->assertNotNull(Subject::find($topic->id), 'A topic that still has questions must not be deleted');
    }

    public function test_admins_cannot_be_suspended_from_the_users_page(): void
    {
        $a = $this->user(['role' => 'Admin']);
        $b = $this->user(['role' => 'Admin']);
        $this->actingAs($a)->patch("/admin/users/{$b->id}/toggle");
        $this->assertSame('Active', $b->fresh()->status);
    }

    // ---------- Robustness, SEO, UI ----------

    public function test_array_query_parameters_do_not_crash_pages(): void
    {
        foreach (['/mcqs?q[]=x', '/mcqs?subject[]=x', '/search?q[]=x', '/practice?category[]=x', '/practice/session?subject[]=x', '/reset-password?token[]=x'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/mcqs?q=planet&difficulty[]=x')->assertOk()->assertSee('value="planet"', false);
    }

    public function test_out_of_range_listing_page_is_404(): void
    {
        $this->get('/mcqs?page=99999')->assertNotFound();
        $this->get('/mcqs?page=2')->assertOk();
    }

    public function test_security_headers(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')->assertHeaderMissing('X-Powered-By');
    }

    public function test_repeated_question_stems_get_unique_titles(): void
    {
        $text = Question::approved()->select('text')->groupBy('text')->havingRaw('count(*) > 1')->value('text');
        $questions = Question::approved()->where('text', $text)->take(3)->get();
        $titles = $questions
            ->map(fn ($q) => preg_match('/<title>(.*?)<\/title>/', $this->get($q->url())->getContent(), $m) ? $m[1] : null);
        $this->assertGreaterThan(1, $questions->count());
        $this->assertCount($questions->count(), $titles->unique());
    }

    public function test_page_level_fixes(): void
    {
        $this->get('/privacy')->assertOk()->assertDontSee('noindex', false);
        $this->get('/terms')->assertOk()->assertDontSee('noindex', false);
        $this->get('/tests/' . PracticeTest::value('slug') . '/take')->assertOk()->assertSee('<h1', false);
        $home = $this->get('/')->assertOk();
        $home->assertDontSee('href="#"', false)->assertSee('<meta name="app-base"', false)->assertSee('id="reportModal"', false);
        $this->get('/mcqs/english/synonyms')->assertSee('data-report="', false);
    }
}
