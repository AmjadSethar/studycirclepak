<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ComputerScienceBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Computer Fundamentals', 'Hardware & Devices', 'Memory & Storage', 'Operating Systems', 'Software & Programming', 'Number Systems & Logic',
        'Networking', 'Internet & Web', 'Databases', 'MS Word', 'MS Excel', 'MS PowerPoint & Shortcuts'];

    public function test_computer_science_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/computer-science-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1239, $report['total']);
        $this->assertSame(1239, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/computer-science-topics-mcqs.csv');
    }

    public function test_every_computer_science_topic_has_at_least_100_questions(): void
    {
        $cs = Category::where('slug', 'computer-science')->firstOrFail();
        $counts = Question::approved()->where('category_id', $cs->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        $this->assertEqualsCanonicalizing(self::TOPICS, $counts->keys()->all());
        $this->assertEqualsCanonicalizing(self::TOPICS, $cs->subjects()->pluck('name')->all());
        foreach (['MS PowerPoint & Shortcuts', 'Number Systems & Logic', 'Internet & Web'] as $topic) {
            $this->get('/practice/session?category=computer-science&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
    }
}
