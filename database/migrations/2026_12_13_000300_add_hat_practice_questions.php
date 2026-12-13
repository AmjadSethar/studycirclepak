<?php

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * HAT practice MCQs: original HAT-style questions for the four HAT sections (sentence completion, antonyms, synonyms,
 * sentence correction and short passages; analogies, classification and critical reasoning; ordering, grouping,
 * syllogism and series puzzles; quantitative word problems), tagged exam-hat so the HAT mocks favour them.
 * Questions the bank already had are tagged instead of added again (hat-1-retag.json), and every NTS GAT-pattern
 * question in the same four categories is tagged for HAT too, since the HAT follows the same GRE-style format.
 * Re-run at the end of DatabaseSeeder (needs the questions).
 */
return new class extends Migration
{
    private const CATEGORIES = ['english', 'verbal-reasoning', 'analytical-reasoning', 'mathematics'];

    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('hat-1-english.csv');
        QuestionBatch::import('hat-1-verbal-reasoning.csv');
        QuestionBatch::import('hat-1-analytical-reasoning.csv');
        QuestionBatch::import('hat-1-mathematics.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/hat-1-retag.json')), true);
        foreach ($retag as $item) {
            $this->addTags(Question::where('text', $item['text']), [...array_map(fn ($exam) => "exam-{$exam}", $item['exams']), 'exam-pattern']);
        }

        $categoryIds = Category::whereIn('slug', self::CATEGORIES)->pluck('id');
        $this->addTags(Question::whereIn('category_id', $categoryIds)->whereJsonContains('tags', 'exam-nts'), ['exam-hat']);
    }

    /** @param  string[]  $add */
    private function addTags($query, array $add): void
    {
        $query->each(function (Question $question) use ($add) {
            $tags = array_values(array_unique([...($question->tags ?? []), ...$add]));
            if ($tags !== ($question->tags ?? [])) {
                $question->tags = $tags;
                $question->saveQuietly();
            }
        });
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
