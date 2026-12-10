<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Exam-pattern questions, round 4: articles, subject-verb agreement, confused words, short reading passages, phrasal
 * verbs, cause and effect, courses of action, word formation, seating puzzles, symbol substitution, fresh word problems,
 * constitution articles, foreign policy, Muslim scholars, Islamic revenue terms and first aid. Same tagging rules as
 * rounds 1-3 (2026_12_11_000400/500/600).
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('exam-pattern-4-english.csv');
        QuestionBatch::import('exam-pattern-4-verbal-reasoning.csv');
        QuestionBatch::import('exam-pattern-4-analytical-reasoning.csv');
        QuestionBatch::import('exam-pattern-4-mathematics.csv');
        QuestionBatch::import('exam-pattern-4-pakistan-studies.csv');
        QuestionBatch::import('exam-pattern-4-everyday-science.csv');
        QuestionBatch::import('exam-pattern-4-general-knowledge.csv');
        QuestionBatch::import('exam-pattern-4-islamiat.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/exam-pattern-4-retag.json')), true);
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
