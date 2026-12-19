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

    public function test_each_commission_exam_has_three_to_seven_tests_that_draw_full_papers(): void
    {
        foreach (HomeController::FEATURED_EXAMS as $slug) {
            $exam = Exam::where('slug', $slug)->firstOrFail();
            $tests = $exam->tests()->get();
            $this->assertGreaterThanOrEqual(3, $tests->count(), $slug);
            $this->assertLessThanOrEqual(7, $tests->count(), $slug); // the home card shows the first four
            $this->assertTrue($tests->contains('kind', 'Mock'), "{$slug} has no mock test");

            foreach ($tests as $test) {
                $this->assertSame($test->totalQuestions(), $test->drawQuestions()->count(), $test->slug);
            }

            $page = $this->get(route('exams.show', $slug))->assertOk();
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
        // The cards are simple links; each exam's tests are listed on its own page.
        $response->assertSee('href="' . route('exams.show', 'css') . '"', false)->assertSee('href="' . route('hat') . '"', false);
        $response->assertDontSee('CSS MPT Full-Length Mock');
        $this->get(route('exams.show', 'css'))->assertOk()->assertSee('CSS MPT Full-Length Mock');
        $this->get(route('exams.show', 'nts'))->assertOk()->assertSee('NTS GAT');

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
            $this->assertGreaterThanOrEqual(500, $tagged, "{$slug} has too few exam-pattern questions");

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

    public function test_exam_pattern_duplicates_are_retired_and_the_wrong_pakistan_answer_is_hidden(): void
    {
        $this->assertSame(1, Question::approved()->where('text', 'How many chambers does the human heart have?')->count());
        $this->assertFalse(Question::approved()->where('text', 'like', '%letters of the word "PAKISTAN" be arranged%')->exists());
        $this->assertSame('20,160', Question::approved()->where('text', 'In how many ways can the letters of the word PAKISTAN be arranged?')
            ->firstOrFail()->correctOptionText());
    }

    public function test_round_four_adds_new_question_types_and_retags_existing_ones(): void
    {
        $new = Question::approved()->where('text', 'Which word CANNOT be formed from the letters of CONSTITUTION?')->firstOrFail();
        $this->assertSame('NATION', $new->correctOptionText());
        $this->assertContains('exam-nts', $new->tags);

        // An existing question matched by round 4 gets the exam tags instead of a second copy.
        $old = Question::approved()->where('text', 'What is the capital of Myanmar?')->get();
        $this->assertCount(1, $old);
        $this->assertContains('exam-css', $old->first()->tags);
    }

    public function test_practice_and_tests_have_an_exit_back_to_where_the_user_came_from(): void
    {
        $slug = 'css-mpt-full-length-mock';
        $testPage = route('tests.show', $slug);
        $exit = fn ($response) => preg_match('/href="([^"]+)"[^>]*id="btnExit"/', $response->getContent(), $m) ? html_entity_decode($m[1]) : null;

        // Test warm-up and the timed test both go back to the test page.
        $this->assertSame($testPage, $exit($this->get("/tests/{$slug}/practice?count=10")));
        $this->assertSame($testPage, $exit($this->get("/tests/{$slug}/take")));

        // Ordinary practice returns to the page on this site that started it...
        $subjectPage = url('/subjects/english');
        $this->assertSame($subjectPage, $exit($this->withHeader('referer', $subjectPage)->get('/practice/session?category=english&count=5')));
        // ...but never to another site; then it falls back to the practice setup for that category.
        $this->assertSame(route('practice', ['category' => 'english']),
            $exit($this->withHeader('referer', 'https://example.com/x')->get('/practice/session?category=english&count=5')));
    }

    public function test_the_shortest_explanations_were_expanded(): void
    {
        $president = Question::approved()
            ->where('text', 'The President must give assent to a bill passed by Parliament, or return it, within:')->firstOrFail();
        $this->assertStringContainsString('Article 75', $president->explanation);
        $this->assertGreaterThan(150, mb_strlen($president->explanation));

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-1.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_second_batch_of_explanations_was_expanded(): void
    {
        $hajira = Question::approved()->where('text', 'Which town is in Poonch district of AJK?')->firstOrFail();
        $this->assertStringContainsString('Rawalakot', $hajira->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-2.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_third_batch_of_explanations_was_expanded(): void
    {
        $albania = Question::approved()->where('text', 'What is the capital of Albania?')->firstOrFail();
        $this->assertStringContainsString('Adriatic', $albania->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-3.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_fourth_batch_of_explanations_was_expanded(): void
    {
        $bile = Question::approved()->where('text', 'Bile helps in the digestion of:')->firstOrFail();
        $this->assertStringContainsString('emulsification', $bile->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-4.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_fifth_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'Ginger is a modified underground:')->firstOrFail();
        $this->assertStringContainsString('rhizome', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-5.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_sixth_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'What is the capital of Italy?')->firstOrFail();
        $this->assertStringContainsString('Vatican', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-6.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_seventh_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'Who wrote "The Hobbit"?')->firstOrFail();
        $this->assertStringContainsString('Bilbo Baggins', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-7.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_eighth_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'Who wrote "Wuthering Heights"?')->firstOrFail();
        $this->assertStringContainsString('Yorkshire moors', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-8.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_ninth_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'Who wrote "Things Fall Apart"?')->firstOrFail();
        $this->assertStringContainsString('Igbo society', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-9.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_the_tenth_batch_of_explanations_was_expanded(): void
    {
        $question = Question::approved()->where('text', 'What is the capital of Paraguay?')->firstOrFail();
        $this->assertStringContainsString('1537', $question->explanation);

        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-10.json')), true);
        $this->assertCount(520, $items);
        foreach ($items as $item) {
            $this->assertGreaterThan(mb_strlen($item['old']), mb_strlen($item['new']), $item['question']);
        }
    }

    public function test_voltmeter_explanations_show_the_real_meter_current(): void
    {
        $this->assertFalse(Question::where('explanation', 'like', '%÷ 0 −%')->exists());
        $this->assertSame(1, Question::where('explanation', 'R_s = V ÷ I_m − R_m = 50 ÷ 0.002 − 10 = 24990 Ω.')->count());
    }

    public function test_a_test_can_be_practised_untimed_before_taking_it(): void
    {
        $slug = 'css-mpt-full-length-mock';
        $this->get("/tests/{$slug}")->assertOk()
            ->assertSee('Practice MCQs first')
            ->assertSee(route('tests.practice', [$slug, 'count' => 25]), false)
            ->assertSee(route('tests.take', $slug), false);

        foreach ([10 => 10, 50 => 50, 999 => 25] as $asked => $expected) {
            $questions = $this->get("/tests/{$slug}/practice?count={$asked}")->assertOk()
                ->assertSee('Practice', false)->viewData('questions');
            $this->assertCount($expected, $questions, "count={$asked}");
            // Practice shows the answer and explanation straight away.
            $this->assertArrayHasKey('explanation', $questions[0]);
        }

        // The exam's own page links to the test.
        $this->get(route('exams.show', 'css'))->assertOk()->assertSee(route('tests.show', $slug), false);
    }
}
