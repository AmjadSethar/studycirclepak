<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Second batch of original GRE-style MCQs, tagged exam-gre (see 2026_12_13_000400 for the exam and its tests).
 * Verbal: one-, two- and three-blank text completions, sentence equivalence, vocabulary (synonyms and antonyms),
 * three reading passages and six short-argument questions (weaken, strengthen, assumption, paradox).
 * Quantitative: harder quantitative comparisons (geometry, statistics, exponents, number properties), problem
 * solving and two data-interpretation sets. Nine near-duplicates already in the bank are tagged instead of added.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('gre-2-english.csv');
        QuestionBatch::import('gre-2-mathematics.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/gre-2-retag.json')), true);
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
