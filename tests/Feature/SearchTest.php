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

    public function test_filler_words_alone_still_search_the_whole_term(): void
    {
        $this->get('/search?q=' . urlencode('who is'))->assertOk();
        $this->assertGreaterThan(0, Question::approved()->search('who is')->count());
    }
}
