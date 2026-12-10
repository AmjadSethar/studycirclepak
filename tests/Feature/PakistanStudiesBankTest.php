<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PakistanStudiesBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Pakistan History', 'Pakistan General Knowledge', 'Defence & Armed Forces', 'Important Days of Pakistan', 'Mountains and Glaciers',
        'Natural Resources', 'Culture of Pakistan', 'Industrial Development', 'Punjab', 'Khyber Pakhtunkhwa', 'Sindh', 'Balochistan', 'ICT, FATA and AJK',
        'Gilgit-Baltistan', 'Land & Climate', 'Education in Pakistan', 'Miscellaneous'];

    /** Topics added by Pakistan Studies batch 1; they start smaller and grow with later batches. */
    private const GROWING_TOPICS = ['Constitution of Pakistan', 'Foreign Policy of Pakistan', 'Economy & Agriculture'];

    public function test_pakistan_studies_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/pakistan-studies-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1717, $report['total']);
        $this->assertSame(1717, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/pakistan-studies-topics-mcqs.csv');
    }

    public function test_every_pakistan_studies_topic_has_at_least_100_questions(): void
    {
        $ps = Category::where('slug', 'pakistan-studies')->firstOrFail();
        $counts = Question::approved()->where('category_id', $ps->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        foreach (self::GROWING_TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(20, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 20 questions");
        }
        $all = array_merge(self::TOPICS, self::GROWING_TOPICS);
        $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
        $this->assertEqualsCanonicalizing($all, $ps->subjects()->pluck('name')->all());
        foreach (['ICT, FATA and AJK', 'Important Days of Pakistan', 'Gilgit-Baltistan'] as $topic) {
            $this->get('/practice/session?category=pakistan-studies&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
        $this->get('/tests/lat-mock-test/take')->assertOk();
    }
}
