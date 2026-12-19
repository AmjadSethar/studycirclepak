<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class JobPostingTest extends TestCase
{
    use DatabaseTransactions;

    private function user(string $role): User
    {
        return User::create(['name' => "Job $role", 'email' => 'job-' . strtolower($role) . '-' . uniqid() . '@example.test',
            'password' => 'secret-pass-1', 'role' => $role])->fresh();
    }

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Assistant Director (BS-17)',
            'organization' => 'Test Investigation Agency',
            'exam_id' => Exam::where('slug', 'government-jobs')->value('id'),
            'testing_agency' => 'FPSC',
            'posts' => 25,
            'pay_scale' => 'BPS-17',
            'qualification' => '16 years education in any discipline',
            'age_limit' => '21-30 years',
            'location' => 'Islamabad',
            'posted_on' => today()->toDateString(),
            'last_date' => today()->addDays(10)->toDateString(),
            'apply_url' => 'https://www.fpsc.gov.pk/apply',
            'advertisement_url' => '',
            'description' => "Apply online.\nTest pattern: MCQs.",
            'status' => 'Open',
        ];
    }

    public function test_admin_can_post_a_job_and_it_appears_publicly(): void
    {
        $admin = $this->user('Admin');

        $this->actingAs($admin)->get('/admin/jobs')->assertOk()->assertSee('Post a Job');
        $payload = $this->payload();
        unset($payload['slug']);
        $this->actingAs($admin)->post('/admin/jobs', $payload)->assertSessionHasNoErrors()->assertRedirect();

        $posting = JobPosting::where('organization', 'Test Investigation Agency')->firstOrFail();
        $this->assertSame('assistant-director-bs-17-test-investigation-agency', $posting->slug);
        $this->assertTrue($posting->isOpen());
        $this->assertSame('10 days left', $posting->deadlineLabel());

        $this->get('/jobs')->assertOk()->assertSee('Assistant Director (BS-17)')->assertSee($posting->url(), false);
        $this->get('/jobs?group=government-jobs')->assertOk()->assertSee('Assistant Director (BS-17)');
        $this->get('/exams/government-jobs')->assertOk()->assertSee('Assistant Director (BS-17)');

        $this->get($posting->url())->assertOk()
            ->assertSee('<h1 class="page-title fs-2">Assistant Director (BS-17)</h1>', false)
            ->assertSee('"@type":"JobPosting"', false)
            ->assertSee('"addressCountry":"PK"', false)
            ->assertSee('href="https://www.fpsc.gov.pk/apply"', false)
            ->assertSee('rel="nofollow noopener noreferrer"', false);

        Cache::flush();
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee($posting->url(), false);

        // A second posting with the same title gets a unique slug.
        $this->actingAs($admin)->post('/admin/jobs', $this->payload())->assertSessionHasNoErrors();
        $this->assertTrue(JobPosting::where('slug', 'assistant-director-bs-17-test-investigation-agency-2')->exists());
    }

    public function test_jobs_close_after_their_last_date_and_can_be_closed_by_admin(): void
    {
        $admin = $this->user('Admin');
        $expired = JobPosting::create($this->payload(['slug' => 'expired-test-job', 'posted_on' => today()->subDays(20), 'last_date' => today()->subDay()]) + ['exam_id' => null]);
        $lastDay = JobPosting::create($this->payload(['slug' => 'last-day-test-job', 'last_date' => today()->toDateString()]));

        $this->assertFalse($expired->isOpen());
        $this->assertSame('Closed', $expired->deadlineLabel());
        $this->assertTrue($lastDay->isOpen());
        $this->assertSame('Last day today', $lastDay->deadlineLabel());

        $this->get('/jobs')->assertOk()->assertDontSee('expired-test-job')->assertSee('last-day-test-job');
        $this->get('/job/expired-test-job')->assertOk()->assertSee('This job is closed')->assertDontSee('Apply online</a>', false);

        $this->actingAs($admin)->patch("/admin/jobs/{$lastDay->id}/toggle")->assertRedirect();
        $this->assertFalse($lastDay->fresh()->isOpen());
        $this->get('/jobs')->assertDontSee('last-day-test-job');

        // Reopening an expired posting warns that it stays closed until the date is extended.
        $this->actingAs($admin)->patch("/admin/jobs/{$expired->id}/toggle");
        $this->actingAs($admin)->patch("/admin/jobs/{$expired->id}/toggle")->assertSessionHas('toast', fn ($t) => str_contains($t[0], 'extend the last date'));
    }

    public function test_admin_can_edit_and_delete_a_job(): void
    {
        $admin = $this->user('Admin');
        $posting = JobPosting::create($this->payload(['slug' => 'edit-me-test-job']));

        $this->actingAs($admin)->put("/admin/jobs/{$posting->id}", $this->payload(['slug' => 'edit-me-test-job', 'title' => 'Deputy Director', 'posts' => 3]))
            ->assertSessionHasNoErrors();
        $this->assertSame('Deputy Director', $posting->fresh()->title);
        $this->assertSame(3, $posting->fresh()->posts);

        $this->actingAs($admin)->delete("/admin/jobs/{$posting->id}")->assertRedirect();
        $this->assertNull(JobPosting::find($posting->id));
        $this->get('/job/edit-me-test-job')->assertNotFound();
    }

    public function test_validation_rejects_bad_links_and_dates(): void
    {
        $admin = $this->user('Admin');

        $this->actingAs($admin)->post('/admin/jobs', $this->payload(['apply_url' => 'javascript:alert(1)']))->assertSessionHasErrors('apply_url');
        $this->actingAs($admin)->post('/admin/jobs', $this->payload(['advertisement_url' => 'not a url']))->assertSessionHasErrors('advertisement_url');
        $this->actingAs($admin)->post('/admin/jobs', $this->payload(['last_date' => today()->subDay()->toDateString()]))->assertSessionHasErrors('last_date');
        $this->actingAs($admin)->post('/admin/jobs', $this->payload(['title' => '']))->assertSessionHasErrors('title');
        $this->actingAs($admin)->post('/admin/jobs', $this->payload(['exam_id' => 999999]))->assertSessionHasErrors('exam_id');
        $this->assertSame(0, JobPosting::where('organization', 'Test Investigation Agency')->count());
    }

    public function test_only_admins_can_manage_jobs(): void
    {
        $this->post('/admin/jobs', $this->payload())->assertRedirect(route('login'));
        $member = $this->user('Member');
        $this->actingAs($member)->get('/admin/jobs')->assertForbidden();
        $this->actingAs($member)->post('/admin/jobs', $this->payload())->assertForbidden();
        $this->assertSame(0, JobPosting::where('organization', 'Test Investigation Agency')->count());
    }

    public function test_exam_group_cards_show_real_open_job_counts(): void
    {
        $exam = Exam::where('slug', 'police-tests')->firstOrFail();
        JobPosting::where('exam_id', $exam->id)->delete();
        $this->assertSame(0, $exam->openJobsCount());

        JobPosting::create($this->payload(['slug' => 'police-count-test', 'exam_id' => $exam->id]));
        $this->assertSame(1, $exam->fresh()->openJobsCount());
        $this->assertSame(1, Exam::withOpenJobs()->find($exam->id)->openJobsCount());
    }
}
