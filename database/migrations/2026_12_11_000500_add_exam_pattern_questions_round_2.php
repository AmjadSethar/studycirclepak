<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Exam-pattern questions, round 2: more original questions on the sub-topics the CSS, FPSC, PMS, NTS and SPSC
 * papers keep returning to, with extra weight on NTS (analogies, series, coding, puzzles, word problems) and FPSC
 * (grammar, vocabulary, GK, arithmetic). Where the bank already had a question on the same point in a subject the
 * exam tests draw from, that question is tagged instead (see 2026_12_11_000400 for the round-1 notes).
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('exam-pattern-2-english.csv');
        QuestionBatch::import('exam-pattern-2-verbal-reasoning.csv');
        QuestionBatch::import('exam-pattern-2-analytical-reasoning.csv');
        QuestionBatch::import('exam-pattern-2-mathematics.csv');
        QuestionBatch::import('exam-pattern-2-current-affairs.csv');
        QuestionBatch::import('exam-pattern-2-pakistan-studies.csv');
        QuestionBatch::import('exam-pattern-2-everyday-science.csv');
        QuestionBatch::import('exam-pattern-2-general-knowledge.csv');
        QuestionBatch::import('exam-pattern-2-islamiat.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/exam-pattern-2-retag.json')), true);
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
