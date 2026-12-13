<?php

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds the GRE General Test (ETS) as an exam group with mocks in the current (September 2023 onward) format:
 * Verbal Reasoning 27 questions in 41 minutes (12 + 15), Quantitative Reasoning 27 in 47 minutes (12 + 15), plus one
 * 30-minute "Analyze an Issue" essay that a multiple-choice site cannot simulate.
 * Also adds original GRE-style MCQs tagged exam-gre: text completion (one and two blanks), sentence equivalence (shown
 * as word pairs), advanced vocabulary and academic reading passages; quantitative comparison, problem solving and
 * data interpretation. The tests are set to Hard, so the half of each section not drawn from exam-gre questions comes
 * from the hardest questions in the bank. Re-run at the end of DatabaseSeeder (needs categories and questions).
 */
return new class extends Migration
{
    /** [test slug, title, description, minutes, kind, [category slug => count, ...]] */
    private const TESTS = [
        ['gre-full-length-mock', 'GRE Full-Length Mock — Verbal & Quantitative', '54 questions in 88 minutes, as in the GRE: 27 Verbal Reasoning and 27 Quantitative Reasoning questions.',
            88, 'Mock', ['english' => 27, 'mathematics' => 27]],
        ['gre-verbal-section-mock', 'GRE Verbal Reasoning Mock', '27 questions in 41 minutes: text completion, sentence equivalence, vocabulary and reading comprehension.',
            41, 'Mock', ['english' => 27]],
        ['gre-quantitative-section-mock', 'GRE Quantitative Reasoning Mock', '27 questions in 47 minutes: quantitative comparison, problem solving and data interpretation.',
            47, 'Mock', ['mathematics' => 27]],
        ['gre-verbal-practice', 'GRE Verbal Practice — Text Completion & Sentence Equivalence', 'GRE-level sentence completion, word-pair and vocabulary questions with explanations after every answer.',
            30, 'Practice', ['english' => 20]],
        ['gre-quantitative-practice', 'GRE Quantitative Practice — Quantitative Comparison', 'Quantitative comparison and problem-solving practice with worked explanations.',
            35, 'Practice', ['mathematics' => 20]],
    ];

    public function up(): void
    {
        $categories = Category::pluck('id', 'slug');
        if ($categories->isEmpty()) {
            return; // fresh install before seeding
        }

        $exam = Exam::updateOrCreate(['slug' => 'gre'], [
            'name' => 'GRE (Graduate Record Examination)', 'organization' => 'ETS — GRE General Test',
            'description' => 'The GRE General Test for master\'s and PhD admission abroad: Verbal Reasoning (27 questions, 41 minutes), Quantitative Reasoning (27 questions, 47 minutes) and one Analytical Writing essay.',
            'icon' => 'Globe', 'category_tags' => ['English', 'Mathematics'],
            'job_count' => 0, 'applicants' => 'Students applying abroad', 'status' => 'Open',
        ]);

        foreach (self::TESTS as [$slug, $title, $description, $minutes, $kind, $mix]) {
            if (array_diff(array_keys($mix), $categories->keys()->all())) {
                continue;
            }
            $single = count($mix) === 1;
            PracticeTest::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'description' => $description,
                'category_id' => $categories[array_key_first($mix)],
                // Stored as a list, not an object: MySQL JSON re-sorts object keys (see PracticeTest::sections()).
                'category_mix' => $single ? null : array_map(fn ($c, $n) => ['category' => $c, 'count' => $n], array_keys($mix), $mix),
                'question_count' => array_sum($mix), 'duration_minutes' => $minutes, 'difficulty' => 'Hard',
                'kind' => $kind, 'exam_id' => $exam->id,
            ]);
        }

        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('gre-1-english.csv');
        QuestionBatch::import('gre-1-mathematics.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/gre-1-retag.json')), true);
        foreach ($retag as $item) {
            $add = [...array_map(fn ($exam) => "exam-{$exam}", $item['exams']), 'exam-pattern'];
            Question::where('text', $item['text'])->each(function (Question $question) use ($add) {
                $question->tags = array_values(array_unique([...($question->tags ?? []), ...$add]));
                $question->saveQuietly();
            });
        }
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so only the tests and the exam group are removed.
        PracticeTest::whereIn('slug', array_column(self::TESTS, 0))->delete();
        Exam::where('slug', 'gre')->delete();
    }
};
