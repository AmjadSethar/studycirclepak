<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReasoningBankTest extends TestCase
{
    use DatabaseTransactions;

    private const BANKS = [
        'analytical-reasoning' => ['file' => 'analytical-reasoning-topics-mcqs.csv', 'total' => 911, 'topics' => [
            'Number Series', 'Letter Series', 'Coding-Decoding', 'Blood Relations', 'Direction Sense', 'Ranking & Arrangement', 'Syllogisms', 'Calendars & Clocks', 'Odd One Out']],
        'verbal-reasoning' => ['file' => 'verbal-reasoning-topics-mcqs.csv', 'total' => 599, 'topics' => [
            'Verbal Analogies', 'Classification', 'Synonyms & Antonyms', 'Alphabet & Dictionary Order', 'Logical Sequence of Words', 'Statements & Conclusions'],
            // Added in batch 1 (December 2026); still growing, so held to a lower minimum.
            'growing' => ['Statements & Assumptions', 'Cause & Effect', 'Course of Action', 'Essential Part', 'Word Formation']],
    ];

    public function test_reasoning_csvs_are_valid_and_already_imported(): void
    {
        foreach (self::BANKS as $bank) {
            $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/' . $bank['file']));
            $this->assertSame([], $report['errors'], $bank['file']);
            $this->assertSame($bank['total'], $report['total'], $bank['file']);
            $this->assertSame($bank['total'], $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/' . $bank['file']);
        }
    }

    public function test_every_reasoning_topic_has_at_least_100_questions(): void
    {
        foreach (self::BANKS as $slug => $bank) {
            $category = Category::where('slug', $slug)->firstOrFail();
            $counts = Question::approved()->where('category_id', $category->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');
            foreach ($bank['topics'] as $topic) {
                $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
            }
            foreach ($bank['growing'] ?? [] as $topic) {
                $this->assertGreaterThanOrEqual(20, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 20 questions");
            }
            $all = [...$bank['topics'], ...($bank['growing'] ?? [])];
            $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
            $this->assertEqualsCanonicalizing($all, $category->subjects()->pluck('name')->all());
            $this->get("/practice/session?category=$slug&subject=" . urlencode($bank['topics'][0]) . '&count=5')->assertOk();
        }
    }
}
