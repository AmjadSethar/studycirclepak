<?php

namespace Tests\Feature;

use App\Models\Question;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use DatabaseTransactions;

    public function test_search_matches_every_word_not_only_the_exact_phrase(): void
    {
        $this->get('/search?q=' . urlencode('who accept islam'))->assertOk()
            ->assertSee('Who was the first man to accept Islam?')
            ->assertDontSee('No results for');
    }

    public function test_exact_phrase_matches_come_first(): void
    {
        $questions = $this->get('/search?q=' . urlencode('first man to accept Islam'))->assertOk()->viewData('results')['questions'];
        $this->assertStringContainsStringIgnoringCase('first man to accept Islam', $questions->first()->text);
    }

    public function test_live_suggestions_return_subjects_exams_and_questions_as_json(): void
    {
        $this->getJson('/search/suggest?q=' . urlencode('who accept islam'))->assertOk()
            ->assertJsonPath('questions.0.title', 'Who was the first man to accept Islam?')
            ->assertJsonStructure(['categories', 'exams', 'questions' => [['title', 'url', 'meta']]]);
        $this->getJson('/search/suggest?q=Mathematics')->assertOk()->assertJsonPath('categories.0.title', 'Mathematics');
        $this->getJson('/search/suggest?q=GIKI')->assertOk()->assertJsonPath('exams.0.url', url('/admission-tests/giki'));
        $this->getJson('/search/suggest?q=a')->assertOk()->assertExactJson(['categories' => [], 'exams' => [], 'questions' => []]);
    }

    public function test_search_boxes_opt_in_to_live_search(): void
    {
        $this->get('/')->assertOk()->assertSee('data-live-search', false);
        $this->get('/search')->assertOk()->assertSee('data-live-search', false);
    }

    public function test_filler_words_alone_still_search_the_whole_term(): void
    {
        $this->get('/search?q=' . urlencode('who is'))->assertOk();
        $this->assertGreaterThan(0, Question::approved()->search('who is')->count());
    }
}
