<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class IslamiatBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Holy Quran', 'Seerah of the Prophet (PBUH)', 'Hadith & Sunnah', 'Beliefs (Iman)', 'Pillars of Islam', 'Prophets (Anbiya)',
        'Khulafa-e-Rashideen', 'Companions & Family of the Prophet', 'Ghazwat (Battles)', 'Islamic History', 'Islamic Months, Events & Places', 'Islamic Terms & Basic Fiqh'];

    /** Topics added by Islamiat batch 1; they start smaller and grow with later batches. */
    private const GROWING_TOPICS = ['Islamic Systems & Human Rights', 'Muslim Scholars & Thinkers'];

    public function test_islamiat_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/islamiat-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1225, $report['total']);
        $this->assertSame(1225, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/islamiat-topics-mcqs.csv');
    }

    public function test_every_islamiat_topic_has_at_least_100_questions(): void
    {
        $isl = Category::where('slug', 'islamiat')->firstOrFail();
        $counts = Question::approved()->where('category_id', $isl->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        foreach (self::GROWING_TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(20, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 20 questions");
        }
        $all = array_merge(self::TOPICS, self::GROWING_TOPICS);
        $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
        $this->assertEqualsCanonicalizing($all, $isl->subjects()->pluck('name')->all());
        foreach (['Seerah of the Prophet (PBUH)', 'Islamic Months, Events & Places', 'Hadith & Sunnah'] as $topic) {
            $this->get('/practice/session?category=islamiat&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
    }
}
