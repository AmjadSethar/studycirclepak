<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CommissionExamsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_each_commission_exam_has_three_to_five_tests_that_draw_full_papers(): void
    {
        foreach (HomeController::FEATURED_EXAMS as $slug) {
            $exam = Exam::where('slug', $slug)->firstOrFail();
            $tests = $exam->tests()->get();
            $this->assertGreaterThanOrEqual(3, $tests->count(), $slug);
            $this->assertLessThanOrEqual(5, $tests->count(), $slug);
            $this->assertTrue($tests->contains('kind', 'Mock'), "{$slug} has no mock test");

            foreach ($tests as $test) {
                $this->assertSame($test->totalQuestions(), $test->drawQuestions()->count(), $test->slug);
            }

            $page = $this->get(route('jobs.show', $slug))->assertOk();
            foreach ($tests as $test) {
                $page->assertSee($test->title);
            }
        }
    }

    public function test_home_featured_section_shows_commission_exams_with_their_tests(): void
    {
        $names = Exam::whereIn('slug', HomeController::FEATURED_EXAMS)->pluck('name', 'slug');
        $ordered = array_map(fn ($slug) => e($names[$slug]), HomeController::FEATURED_EXAMS);

        $response = $this->get('/')->assertOk();
        $response->assertSeeInOrder(['Featured Practice Tests', ...$ordered], false);
        $response->assertSee('CSS MPT Full-Length Mock');
        $response->assertSee('NTS GAT');

        // Each featured exam appears once on the page (not repeated under Popular Exams).
        $html = $response->getContent();
        foreach ($ordered as $name) {
            $this->assertSame(1, substr_count($html, '>'.$name.'<'), "$name should appear once");
        }
    }

    public function test_exam_tests_favour_questions_tagged_for_that_exam(): void
    {
        foreach (HomeController::FEATURED_EXAMS as $slug) {
            $tagged = Question::approved()->where('tags', 'like', '%"exam-' . $slug . '"%')->count();
            $this->assertGreaterThanOrEqual(150, $tagged, "{$slug} has too few exam-pattern questions");

            $mock = Exam::where('slug', $slug)->firstOrFail()->tests()->where('kind', 'Mock')->orderByDesc('question_count')->firstOrFail();
            $drawn = $mock->drawQuestions();
            $this->assertSame($mock->totalQuestions(), $drawn->unique('id')->count(), $mock->slug);
            $fromExam = $drawn->filter(fn ($q) => in_array('exam-' . $slug, $q->tags ?? [], true))->count();
            $this->assertGreaterThanOrEqual(10, $fromExam, "{$mock->slug} drew only {$fromExam} exam-pattern questions");
        }
    }

    public function test_full_length_mocks_open(): void
    {
        foreach (['css-mpt-full-length-mock', 'spsc-cce-screening-mock', 'nts-gat-general-arts-mock'] as $slug) {
            $this->get("/tests/{$slug}")->assertOk();
            $this->get("/tests/{$slug}/take")->assertOk();
        }
    }
}
