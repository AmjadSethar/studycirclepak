<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * First batch of original FAST-NU and UET ECAT-style MCQs (see 2026_12_16_000300 for the exam groups).
 * Tagged exam-fast-nu and/or exam-uet-ecat, so those mocks draw half of each section from them.
 * Mathematics (FSc calculus, analytic geometry, algebra, trigonometry and the basic maths of the FAST BBA test),
 * computer science, English and analytical reasoning for both; physics, chemistry and statistics for ECAT only.
 * Sixty questions already in the bank are tagged instead of added again.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('uni-2-mathematics.csv');
        QuestionBatch::import('uni-2-physics.csv');
        QuestionBatch::import('uni-2-chemistry.csv');
        QuestionBatch::import('uni-2-computer-science.csv');
        QuestionBatch::import('uni-2-english.csv');
        QuestionBatch::import('uni-2-analytical-reasoning.csv');
        QuestionBatch::import('uni-2-statistics.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/uni-2-retag.json')), true);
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
        // Questions may already have attempts and bookmarks, so nothing is removed.
    }
};
