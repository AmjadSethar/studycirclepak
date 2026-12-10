<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Exam-pattern questions for the CSS, FPSC, PMS, NTS and SPSC tests.
 *
 * Recent papers and official syllabi were read for the sub-topics they keep returning to (for example SPSC asks which
 * district a Sindh landmark is in, CSS MPT asks about IR acronyms and strategic straits, NTS GAT uses analogies,
 * sentence completion and critical reasoning). New original questions were written on those sub-topics and tagged
 * "exam-<slug>" for each exam whose papers they match; PracticeTest::drawQuestions() gives tagged questions priority.
 * Where the bank already had a question on the same point, that question is tagged instead of adding a near-copy.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('exam-pattern-english.csv');
        QuestionBatch::import('exam-pattern-verbal-reasoning.csv');
        QuestionBatch::import('exam-pattern-analytical-reasoning.csv');
        QuestionBatch::import('exam-pattern-mathematics.csv');
        QuestionBatch::import('exam-pattern-current-affairs.csv');
        QuestionBatch::import('exam-pattern-pakistan-studies.csv');
        QuestionBatch::import('exam-pattern-everyday-science.csv');
        QuestionBatch::import('exam-pattern-general-knowledge.csv');
        QuestionBatch::import('exam-pattern-islamiat.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/exam-pattern-retag.json')), true);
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
