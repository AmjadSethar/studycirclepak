<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class McqImageTest extends TestCase
{
    use DatabaseTransactions;

    private function user(string $role): User
    {
        return User::create(['name' => "$role user", 'email' => strtolower($role).'-'.uniqid().'@example.test', 'password' => 'secret-pass-1', 'role' => $role])->fresh();
    }

    public function test_admins_can_open_the_generator(): void
    {
        $this->actingAs($this->user('Admin'))->get('/admin/mcq-images')->assertOk()->assertSee('MCQ Images');
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/mcq-images')->assertRedirect(route('login'));
    }

    public function test_members_are_refused(): void
    {
        $this->actingAs($this->user('Member'))->get('/admin/mcq-images')->assertForbidden();
    }

    public function test_it_picks_short_approved_questions_from_the_chosen_subject(): void
    {
        $response = $this->actingAs($this->user('Admin'))->get('/admin/mcq-images?category=mathematics&count=4&difficulty=Easy&layout=single')->assertOk();

        $questions = $response->viewData('questions');
        $this->assertCount(4, $questions);
        $this->assertSame('mathematics', $response->viewData('category')->slug);
        $this->assertSame('single', $response->viewData('layout'));
        // The image prints the subject, never a layout name, and the site address in lower case.
        $response->assertSee('const subject = "Mathematics";', false)->assertSee("const site = 'studycirclepak.com';", false);
        foreach ($questions as $q) {
            $this->assertLessThanOrEqual(180, mb_strlen($q['text']));
            $this->assertContains($q['answer'], ['A', 'B', 'C', 'D']);
            $row = Question::where('text', $q['text'])->where('difficulty', 'Easy')->first();
            $this->assertNotNull($row);
            $this->assertSame('Approved', $row->status);
            $this->assertSame('mathematics', $row->category->slug);
        }
    }

    public function test_bad_parameters_fall_back_to_defaults(): void
    {
        $response = $this->actingAs($this->user('Admin'))->get('/admin/mcq-images?category=nope&count=99&layout=weird&difficulty=Impossible')->assertOk();
        $this->assertSame(10, $response->viewData('count'));
        $this->assertSame('set', $response->viewData('layout'));
        $this->assertNull($response->viewData('difficulty'));
        $this->assertSame('general-knowledge', $response->viewData('category')->slug);
    }

    public function test_video_maker_picks_up_to_three_short_questions(): void
    {
        $response = $this->actingAs($this->user('Admin'))->get('/admin/mcq-videos?category=general-knowledge&count=9')->assertOk()->assertSee('MCQ Videos');

        $this->assertSame(3, $response->viewData('count'));
        $questions = $response->viewData('questions');
        $this->assertCount(3, $questions);
        foreach ($questions as $q) {
            $this->assertLessThanOrEqual(150, mb_strlen($q['text']));
            foreach ($q['options'] as $option) {
                $this->assertLessThanOrEqual(45, mb_strlen((string) $option));
            }
        }
    }

    public function test_members_cannot_open_the_video_maker(): void
    {
        $this->actingAs($this->user('Member'))->get('/admin/mcq-videos')->assertForbidden();
    }

    public function test_exam_picks_that_exams_tagged_questions_across_subjects(): void
    {
        $admin = $this->user('Admin');
        foreach (['hat' => 'HAT', 'gre' => 'GRE'] as $slug => $label) {
            $response = $this->actingAs($admin)->get("/admin/mcq-images?exam=$slug&count=5")->assertOk();
            $this->assertSame($label, $response->viewData('label'));
            $this->assertNull($response->viewData('category'));
            $questions = $response->viewData('questions');
            $this->assertCount(5, $questions);
            foreach ($questions as $q) {
                $this->assertContains("exam-$slug", Question::where('text', $q['text'])->firstOrFail()->tags ?? []);
            }
        }

        // Exam plus subject narrows to both, and the videos page offers the same exams.
        $response = $this->actingAs($admin)->get('/admin/mcq-videos?exam=gre&category=mathematics&count=2')->assertOk()->assertSee('GRE (');
        $this->assertSame('GRE Mathematics', $response->viewData('label'));
        foreach ($response->viewData('questions') as $q) {
            $row = Question::where('text', $q['text'])->firstOrFail();
            $this->assertSame('mathematics', $row->category->slug);
            $this->assertContains('exam-gre', $row->tags ?? []);
        }
    }
}
