<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EverydayScienceBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Physics', 'Chemistry', 'Biology', 'Human Body', 'Diseases & Health', 'Vitamins, Minerals & Nutrition', 'Inventions & Discoveries',
        'Scientists', 'Units & Measuring Instruments', 'Space & Astronomy', 'Environment & Ecology', 'Everyday Technology'];

    /** Topics added by Everyday Science batch 1; they start smaller and grow with later batches. */
    private const GROWING_TOPICS = ['Food Science', 'First Aid & Safety'];

    public function test_everyday_science_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/everyday-science-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1248, $report['total']);
        $this->assertSame(1248, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/everyday-science-topics-mcqs.csv');
    }

    public function test_every_everyday_science_topic_has_at_least_100_questions(): void
    {
        $es = Category::where('slug', 'everyday-science')->firstOrFail();
        $counts = Question::approved()->where('category_id', $es->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        foreach (self::GROWING_TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(20, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 20 questions");
        }
        $all = array_merge(self::TOPICS, self::GROWING_TOPICS);
        $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
        $this->assertEqualsCanonicalizing($all, $es->subjects()->pluck('name')->all());
        foreach (['Vitamins, Minerals & Nutrition', 'Units & Measuring Instruments', 'Diseases & Health'] as $topic) {
            $this->get('/practice/session?category=everyday-science&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
    }
}
