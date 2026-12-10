<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Exam-pattern questions, round 3: question types the bank had little of (error spotting, reported speech, articles,
 * subject-verb agreement, commonly confused words, critical-reasoning arguments), new puzzles and word problems, and
 * more Pakistan Movement, constitution and Sindh history. Same tagging rules as rounds 1 and 2 (2026_12_11_000400/500).
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('exam-pattern-3-english.csv');
        QuestionBatch::import('exam-pattern-3-verbal-reasoning.csv');
        QuestionBatch::import('exam-pattern-3-analytical-reasoning.csv');
        QuestionBatch::import('exam-pattern-3-mathematics.csv');
        QuestionBatch::import('exam-pattern-3-current-affairs.csv');
        QuestionBatch::import('exam-pattern-3-pakistan-studies.csv');
        QuestionBatch::import('exam-pattern-3-everyday-science.csv');
        QuestionBatch::import('exam-pattern-3-general-knowledge.csv');
        QuestionBatch::import('exam-pattern-3-islamiat.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/exam-pattern-3-retag.json')), true);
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
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
