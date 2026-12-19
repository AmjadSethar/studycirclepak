<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LawPreparationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_law_hub_page_renders_with_content(): void
    {
        $this->get('/law-preparation')->assertOk()
            ->assertSee('LAT &amp; Law-GAT Preparation', false)
            ->assertSee('Law-GAT Full-Length Mock')
            ->assertSee('Constitutional Law')
            ->assertSee('Audi alteram partem')
            ->assertSee('Asma Jilani');
    }

    public function test_law_pages_across_the_site_render(): void
    {
        $this->assertNotNull(Category::where('slug', 'law')->first(), 'Run: php artisan db:seed --class=LawContentSeeder');

        foreach (['/mcqs/law', '/categories', '/exams/law-tests', '/tests/law-gat-full-length-mock', '/mock-tests', '/'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_law_tests_and_subject_practice_serve_law_questions(): void
    {
        $this->get('/tests/law-gat-full-length-mock/take')->assertOk();
        $this->get('/practice/session?category=law&subject=' . urlencode('Legal Reasoning') . '&count=10')
            ->assertOk()->assertSee('Principle:');
    }

    public function test_lat_mock_draws_each_section_from_its_own_category_in_order(): void
    {
        $test = PracticeTest::where('slug', 'lat-mock-test')->firstOrFail();
        $slugById = Category::pluck('slug', 'id');

        $response = $this->get('/tests/lat-mock-test/take')->assertOk();
        $ids = collect($response->viewData('questions'))->pluck('id');
        $this->assertCount(65, $ids);
        $this->assertCount(65, $ids->unique());

        $byId = Question::whereIn('id', $ids)->get()->keyBy('id');
        $order = $ids->map(fn ($id) => $slugById[$byId[$id]->category_id]);
        $this->assertSame(
            ['english' => 20, 'general-knowledge' => 20, 'islamiat' => 10, 'pakistan-studies' => 10, 'mathematics' => 5],
            $order->countBy()->all(),
        );
        // Sections stay together and in paper order.
        $this->assertSame(['english', 'general-knowledge', 'islamiat', 'pakistan-studies', 'mathematics'], $order->unique()->values()->all());
        $this->assertSame(65, $test->totalQuestions());
    }

    public function test_lat_mock_detail_lists_sections_and_can_be_submitted(): void
    {
        $this->get('/tests/lat-mock-test')->assertOk()->assertSee('Sections, in paper order')->assertSee('Pakistan Studies');

        // Take the test as a browser would: the server issues the questions and a sitting token.
        $html = $this->get('/tests/lat-mock-test/take')->assertOk()->getContent();
        preg_match('/sittingToken: "([^"]+)"/', $html, $token);
        preg_match('/questions: (\[.*?\]),\n/s', $html, $questions);
        $ids = array_column(json_decode($questions[1], true), 'id');
        $this->assertCount(65, $ids);

        $result = $this->postJson('/tests/submit', ['sittingToken' => $token[1], 'answers' => [$ids[0] => 'A']])->assertCreated();
        $this->assertSame(65, \App\Models\TestResult::findOrFail($result->json('id'))->total_questions);
    }

    public function test_single_category_tests_are_unchanged_and_admin_list_shows_mix(): void
    {
        $gat = PracticeTest::where('slug', 'law-gat-mock-test')->firstOrFail();
        $this->assertFalse($gat->isMixed());
        $drawn = $gat->drawQuestions();
        $this->assertCount(50, $drawn);
        $this->assertTrue($drawn->every(fn ($q) => $q->category_id === $gat->category_id));

        $admin = User::where('role', 'Admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin/assessments')->assertOk()->assertSee('English 20, General Knowledge 20');
    }
}
