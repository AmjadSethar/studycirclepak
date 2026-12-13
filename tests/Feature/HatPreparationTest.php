<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\PracticeTest;
use App\Models\Question;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class HatPreparationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_hat_hub_page_renders_with_categories_and_tests(): void
    {
        $this->get('/hat-preparation')->assertOk()
            ->assertSee('HAT Preparation (HEC Aptitude Test)')
            ->assertSee('HAT-General')
            ->assertSee('Management Sciences, Business Education')
            ->assertSee('HAT-I Full-Length Mock')
            ->assertSee('HAT Analytical Reasoning Practice');

        foreach (['/jobs/hat', '/tests/hat-iii-full-length-mock', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/sitemaps/pages.xml')->assertOk()->assertSee('/hat-preparation');
    }

    public function test_hat_mocks_follow_the_hec_section_weights(): void
    {
        // Verbal (English + Verbal Reasoning) / Analytical / Quantitative, out of 100.
        $weights = [
            'hat-i-full-length-mock' => [30, 30, 40],
            'hat-ii-full-length-mock' => [30, 40, 30],
            'hat-iii-full-length-mock' => [40, 35, 25],
            'hat-iv-full-length-mock' => [40, 30, 30],
        ];
        foreach ($weights as $slug => [$verbal, $analytical, $quant]) {
            $test = PracticeTest::where('slug', $slug)->firstOrFail();
            $this->assertSame('hat', $test->exam->slug);
            $this->assertSame(120, $test->duration_minutes);
            $mix = $test->sections()->mapWithKeys(fn ($s) => [$s['category']->slug => $s['count']]);
            $this->assertSame($verbal, $mix['english'] + $mix['verbal-reasoning'], $slug);
            $this->assertSame($analytical, $mix['analytical-reasoning'], $slug);
            $this->assertSame($quant, $mix['mathematics'], $slug);
            $this->assertSame(100, $test->totalQuestions(), $slug);
        }
    }

    public function test_a_hat_mock_draws_100_questions_from_the_right_banks(): void
    {
        $response = $this->get('/tests/hat-ii-full-length-mock/take')->assertOk();
        $ids = collect($response->viewData('questions'))->pluck('id');
        $this->assertCount(100, $ids->unique());

        $slugById = Category::pluck('slug', 'id');
        $counts = Question::whereIn('id', $ids)->pluck('category_id')->map(fn ($id) => $slugById[$id])->countBy()->all();
        ksort($counts);
        $this->assertSame(['analytical-reasoning' => 40, 'english' => 15, 'mathematics' => 30, 'verbal-reasoning' => 15], $counts);
    }
}
