<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * First batch of original GIKI- and NUST NET-style MCQs at FSc level (see 2026_12_16_000300 for the exam groups).
 * Tagged exam-giki and exam-nust-net, so the university mocks draw half of each section from them.
 * Mathematics: limits, differentiation, integration, analytical geometry and conics, vectors, trigonometry,
 * matrices, sequences, permutations, binomial theorem, probability, complex numbers and quadratics.
 * Physics: measurement, motion, energy, fluids, oscillations, waves, optics, thermodynamics, electricity,
 * magnetism, modern physics and electronics. Chemistry and Computer Science (NET only), English and intelligence.
 * Thirty-four questions already in the bank are tagged instead of added again.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('uni-1-mathematics.csv');
        QuestionBatch::import('uni-1-physics.csv');
        QuestionBatch::import('uni-1-chemistry.csv');
        QuestionBatch::import('uni-1-computer-science.csv');
        QuestionBatch::import('uni-1-english.csv');
        QuestionBatch::import('uni-1-analytical-reasoning.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/uni-1-retag.json')), true);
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
