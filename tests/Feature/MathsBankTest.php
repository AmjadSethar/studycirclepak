<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MathsBankTest extends TestCase
{
    use DatabaseTransactions;

    private const TOPICS = [
        'Basic Maths', 'Arithmetic', 'Average', 'Boats and Streams', 'Compound Interest', 'Areas', 'Height and Distance', 'Discount',
        'Men and Food', 'Simple Interest', 'Mixtures and Alligation', 'Mensuration', 'Partnership', 'Odd Man Out Series', 'Pipes and Cisterns',
        'Volumes', 'Permutations and Combinations', 'Probability', 'LCM and HCF', 'Problems on Numbers', 'Profit and Loss', 'Quadratic Equations',
        'Races and Games', 'Ratio and Proportion', 'Simple Equations', 'Simplification and Approximation', 'Stocks and Shares', 'Time and Distance',
        'Time and Work', 'Volume and Surface Area', 'Percentage',
    ];

    /** FSc topics added for the GIKI and NUST entry tests; they start smaller and grow with later batches. */
    private const GROWING_TOPICS = ['Algebra & Trigonometry', 'Calculus & Analytic Geometry'];

    public function test_maths_csv_is_valid_and_already_imported(): void
    {
        $report = (new QuestionImporter(dryRun: true))->import(database_path('seeders/data/mathematics-topics-mcqs.csv'));
        $this->assertSame([], $report['errors']);
        $this->assertSame(3100, $report['total']);
        $this->assertSame(3100, $report['duplicates'], 'Run: php artisan questions:import database/seeders/data/mathematics-topics-mcqs.csv');
    }

    public function test_every_maths_topic_has_at_least_100_questions_and_no_old_subjects_remain(): void
    {
        $maths = Category::where('slug', 'mathematics')->firstOrFail();
        $counts = Question::approved()->where('category_id', $maths->id)->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject');

        foreach (self::TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(100, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 100 questions");
        }
        foreach (self::GROWING_TOPICS as $topic) {
            $this->assertGreaterThanOrEqual(10, (int) ($counts[$topic] ?? 0), "Topic \"{$topic}\" has fewer than 10 questions");
        }
        $all = [...self::TOPICS, ...self::GROWING_TOPICS];
        $this->assertEqualsCanonicalizing($all, $counts->keys()->all());
        $this->assertEqualsCanonicalizing($all, $maths->subjects()->pluck('name')->all());
    }

    public function test_correct_answers_are_one_of_the_options_and_topics_render(): void
    {
        $maths = Category::where('slug', 'mathematics')->firstOrFail();
        Question::where('category_id', $maths->id)->inRandomOrder()->take(300)->get()->each(function (Question $q) {
            $this->assertCount(4, array_unique($q->options()), $q->text);
            $this->assertContains($q->correct_answer, ['A', 'B', 'C', 'D']);
        });
        foreach (['Height and Distance', 'Probability', 'Odd Man Out Series'] as $topic) {
            $this->get('/practice/session?category=mathematics&subject=' . urlencode($topic) . '&count=5')->assertOk();
        }
        $this->get('/tests/lat-mock-test/take')->assertOk();
    }
}
