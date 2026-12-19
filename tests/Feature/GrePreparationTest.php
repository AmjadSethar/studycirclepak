<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\PracticeTest;
use App\Models\Question;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GrePreparationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_gre_guide_renders_with_format_questions_and_tests(): void
    {
        $sample = Question::whereJsonContains('tags', 'batch-2026-12-gre1')->orderBy('id')->firstOrFail();

        $this->get('/gre-preparation')->assertOk()
            ->assertSee('GRE Preparation')
            ->assertSee('1 h 58 min')
            ->assertSee('Quantitative comparison')
            ->assertSee('GRE Full-Length Mock')
            ->assertSee('GRE practice MCQs')
            ->assertSee($sample->url(), false)
            ->assertSee('href="' . route('hat') . '"', false);

        foreach (['/exams/gre', '/tests/gre-full-length-mock', '/tests/gre-quantitative-section-mock'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/exams/gre')->assertSee('GRE preparation guide');
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee('/gre-preparation');
        // Reachable from every page through the "Test Prep" menu.
        $this->get('/')->assertSee('href="' . route('gre') . '"', false)->assertSee('Test Prep');
    }

    public function test_gre_mocks_use_the_current_section_lengths_and_timings(): void
    {
        $expected = [
            'gre-full-length-mock' => [['english' => 27, 'mathematics' => 27], 88],
            'gre-verbal-section-mock' => [['english' => 27], 41],
            'gre-quantitative-section-mock' => [['mathematics' => 27], 47],
        ];
        foreach ($expected as $slug => [$mix, $minutes]) {
            $test = PracticeTest::where('slug', $slug)->firstOrFail();
            $this->assertSame('gre', $test->exam->slug);
            $this->assertSame('Hard', $test->difficulty);
            $this->assertSame($minutes, $test->duration_minutes, $slug);
            $this->assertSame(array_sum($mix), $test->totalQuestions(), $slug);
            if (count($mix) > 1) {
                $this->assertSame($mix, $test->sections()->mapWithKeys(fn ($s) => [$s['category']->slug => $s['count']])->all());
            }
        }

        $response = $this->get('/tests/gre-full-length-mock/take')->assertOk();
        $ids = collect($response->viewData('questions'))->pluck('id');
        $this->assertCount(54, $ids->unique());
        $slugById = Category::pluck('slug', 'id');
        $this->assertSame(['english' => 27, 'mathematics' => 27],
            Question::whereIn('id', $ids)->pluck('category_id')->map(fn ($id) => $slugById[$id])->countBy()->sortKeys()->all());
    }

    public function test_gre_questions_are_tagged_and_quantitative_comparisons_use_the_standard_choices(): void
    {
        $this->assertSame(99, Question::approved()->whereJsonContains('tags', 'batch-2026-12-gre1')->whereJsonContains('tags', 'exam-gre')->count());
        $this->assertGreaterThanOrEqual(103, Question::approved()->whereJsonContains('tags', 'exam-gre')->count());

        $choices = ['Quantity A is greater', 'Quantity B is greater', 'The two quantities are equal', 'The relationship cannot be determined from the information given'];
        $comparisons = Question::whereJsonContains('tags', 'batch-2026-12-gre1')->where('text', 'like', 'Compare Quantity A and Quantity B.%')->get();
        $this->assertCount(25, $comparisons);
        foreach ($comparisons as $question) {
            // Same fixed order as on the real test.
            $this->assertSame($choices, [$question->option_a, $question->option_b, $question->option_c, $question->option_d], $question->text);
        }
        $first = $comparisons->firstWhere('text', "Compare Quantity A and Quantity B.\nGiven: x > 0\nQuantity A: x ÷ (x + 1)\nQuantity B: 1");
        $this->assertSame('Quantity B is greater', $first->correctOptionText());
    }
}
