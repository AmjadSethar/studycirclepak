<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GeneralKnowledgeBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['World Geography', 'World History', 'Capitals & Currencies', 'Famous Personalities', 'Inventions & Discoveries',
        'Books & Authors', 'Sports & Awards', 'International Organizations', 'Abbreviations', 'First in the World'];

    public function test_gk_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/general-knowledge-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1054, $report['total']);
        $this->assertSame(1054, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/general-knowledge-topics-mcqs.csv');
    }

    public function test_every_gk_topic_has_at_least_100_questions(): void
    {
        $gk = Category::where('slug', 'general-knowledge')->firstOrFail();
        $counts = Question::approved()->where('category_id', $gk->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        $this->assertEqualsCanonicalizing(self::TOPICS, $counts->keys()->all());
        $this->assertEqualsCanonicalizing(self::TOPICS, $gk->subjects()->pluck('name')->all());
        foreach (['Capitals & Currencies', 'Abbreviations', 'First in the World'] as $topic) {
            $this->get('/practice/session?category=general-knowledge&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
    }
}
