<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EnglishBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = [
        'Antonyms', 'Synonyms', 'Fill in the Blanks', 'Related Pairs & Analogies', 'One Word Substitutes', 'Active & Passive Voice',
        'Idioms & Phrases', 'Spelling', 'Prepositions', 'Analytical Reasoning', 'Parts of Speech', 'Read the Passage',
    ];

    public function test_english_csvs_are_valid_and_already_imported(): void
    {
        foreach (['english-mcqs.csv' => 300, 'english-topics-mcqs.csv' => 993] as $file => $rows) {
            $report = (new QuestionImporter(dryRun: true))->import(database_path("seeders/data/{$file}"));
            $this->assertSame([], $report['errors'], $file);
            $this->assertSame($rows, $report['total'], $file);
            $this->assertSame($rows, $report['duplicates'], "{$file} not imported yet. Run: php artisan questions:import database/seeders/data/{$file}");
        }
    }

    public function test_every_english_topic_has_at_least_100_questions(): void
    {
        $english = Category::where('slug', 'english')->firstOrFail();
        $counts = Question::approved()->where('category_id', $english->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        $this->assertEqualsCanonicalizing(
            array_merge(self::TOPICS, ['Sentence Correction', 'Direct & Indirect Speech', 'Tenses', 'Articles', 'Subject-Verb Agreement', 'Commonly Confused Words']),
            $english->subjects()->pluck('name')->all(),
        );
    }

    public function test_topic_practice_and_passages_render(): void
    {
        foreach (['Read the Passage', 'Analytical Reasoning', 'Related Pairs & Analogies'] as $topic) {
            $this->get('/practice/session?category=english&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
        $this->get('/mcqs/english?subject=' . urlencode('Spelling'))->assertStatus(301);
        $this->get('/mcqs/english/spelling')->assertOk();
        $this->assertStringContainsString('white-space: pre-line', file_get_contents(public_path('css/app.css')));
    }
}
