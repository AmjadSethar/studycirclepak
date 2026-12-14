<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Second batch of original HAT-style MCQs, tagged exam-hat and exam-nts (see 2026_12_13_000200 for the HAT exam and its tests).
 * Analytical reasoning: four puzzle sets (seating row, clinic schedule, school activities, round table), blood relations,
 * directions, coding, number and letter series, calendars, clocks, syllogisms and odd-one-out.
 * Verbal reasoning: analogies, assumptions, conclusions, cause and effect, classification and courses of action.
 * English: two reading passages, sentence completion, grammar and vocabulary. Mathematics: problem solving and one
 * data set. Thirty-three near-duplicates already in the bank are tagged instead of added.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('hat-2-analytical-reasoning.csv');
        QuestionBatch::import('hat-2-verbal-reasoning.csv');
        QuestionBatch::import('hat-2-english.csv');
        QuestionBatch::import('hat-2-mathematics.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/hat-2-retag.json')), true);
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
