<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LawBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = ['Civil Procedure (CPC)', 'Constitutional Law', 'Criminal Law (PPC)', 'Criminal Procedure (CrPC)', 'International Law',
        'Islamic Jurisprudence & Family Law', 'Jurisprudence', 'Law of Contract', 'Law of Evidence (Qanun-e-Shahadat)', 'Law of Torts',
        'Legal Maxims & Terminology', 'Legal Reasoning'];

    public function test_law_topics_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/law-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(1150, $report['total']);
        $this->assertSame(1150, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/law-topics-mcqs.csv');
    }

    public function test_every_law_topic_has_at_least_100_questions(): void
    {
        $law = Category::where('slug', 'law')->firstOrFail();
        $counts = Question::approved()->where('category_id', $law->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        $this->assertEqualsCanonicalizing(self::TOPICS, $counts->keys()->all());
        $this->assertEqualsCanonicalizing(self::TOPICS, $law->subjects()->pluck('name')->all());
    }

    public function test_law_pages_and_full_length_mock_draw_from_the_bigger_bank(): void
    {
        $this->get('/mcqs/law/constitutional-law')->assertOk()->assertSee('Constitutional Law MCQs');
        $this->get('/mcqs/law/legal-reasoning?page=5')->assertOk();
        $this->get('/practice/session?category=law&subject=' . urlencode('Law of Torts') . '&count=20')->assertOk();

        // The 100-question Law-GAT mock can now be filled entirely from Mixed-difficulty law questions with no repeats.
        $mock = PracticeTest::where('slug', 'law-gat-full-length-mock')->firstOrFail();
        $ids = $mock->drawQuestions()->pluck('id');
        $this->assertCount(100, $ids);
        $this->assertCount(100, $ids->unique());
    }
}
