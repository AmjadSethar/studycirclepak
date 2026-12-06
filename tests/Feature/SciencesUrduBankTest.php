<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Database\Seeders\TopicBankSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Subject banks from every TopicBankSeeder (sciences, Urdu, social sciences): each subject is checked once its CSV exists. */
class SciencesUrduBankTest extends TestCase
{
    use DatabaseTransactions;

    private function built(): array
    {
        return array_filter(TopicBankSeeder::allCategories(), fn ($c, $slug) => is_file(database_path("seeders/data/{$slug}-topics-mcqs.csv")), ARRAY_FILTER_USE_BOTH);
    }

    public function test_each_csv_is_valid_and_already_imported(): void
    {
        $this->assertNotEmpty($this->built());
        foreach (array_keys($this->built()) as $slug) {
            $report = (new QuestionImporter(dryRun: true))->import(database_path("seeders/data/{$slug}-topics-mcqs.csv"));
            $this->assertSame([], $report['errors'], $slug);
            $this->assertSame($report['total'], $report['duplicates'], "Run: php artisan db:seed (subject bank seeders) ({$slug})");
        }
    }

    public function test_every_topic_has_at_least_100_questions_and_pages_load(): void
    {
        foreach ($this->built() as $slug => $cfg) {
            $category = Category::where('slug', $slug)->firstOrFail();
            $counts = Question::approved()->where('category_id', $category->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');
            foreach ($cfg['topics'] as $topic) {
                $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "{$slug}: \"{$topic}\" has fewer than 100 questions");
            }
            $this->assertEqualsCanonicalizing($cfg['topics'], $counts->keys()->all(), $slug);
            $this->assertEqualsCanonicalizing($cfg['topics'], $category->subjects()->pluck('name')->all(), $slug);

            $this->get("/mcqs/{$slug}")->assertOk();
            $this->get("/mcqs/{$slug}/" . \Illuminate\Support\Str::slug($cfg['topics'][0]))->assertOk();
            $this->get("/practice/session?category={$slug}&count=10")->assertOk();
        }
    }
}
