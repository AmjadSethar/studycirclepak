<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CurrentAffairsBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Pakistan Office Holders', 'Pakistan Affairs', 'World Leaders', 'International Organisations', 'World Affairs', 'Sports & Awards'];

    /** Newer topics that are still growing, so they are not held to the 100-question minimum yet. */
    private const GROWING_TOPICS = ['Foreign Ministers', 'Ambassadors'];

    public function test_current_affairs_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/current-affairs-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(600, $report['total']);
        $this->assertSame(600, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/current-affairs-topics-mcqs.csv');
    }

    public function test_every_current_affairs_topic_has_at_least_100_questions(): void
    {
        $ca = Category::where('slug', 'current-affairs')->firstOrFail();
        $counts = Question::approved()->where('category_id', $ca->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        foreach (self::GROWING_TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(10, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 10 questions");
        }
        $all = [...self::TOPICS, ...self::GROWING_TOPICS];
        $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
        $this->assertEqualsCanonicalizing($all, $ca->subjects()->pluck('name')->all());
        $this->get('/practice/session?category=current-affairs&subject=' . urlencode('Pakistan Office Holders') . '&count=5')->assertOk();
    }
}
