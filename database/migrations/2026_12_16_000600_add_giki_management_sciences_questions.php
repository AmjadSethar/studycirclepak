<?php

use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Original MCQs for the GIKI BS Management Sciences test: business arithmetic (percentages, profit and loss,
 * discounts, interest, ratios, partnerships, break-even), English and analytical reasoning.
 * They carry exam-giki-management as well as exam-giki. The Management Sciences mock draws on that tag
 * (see PracticeTest::TEST_TAGS), so its maths section is not filled with the FSc calculus written for the engineering test.
 * GIKI English and analytical questions from the first batch suit both tests, so they get the tag too.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('uni-3-mathematics.csv');
        QuestionBatch::import('uni-3-english.csv');
        QuestionBatch::import('uni-3-analytical-reasoning.csv');

        $retag = json_decode(file_get_contents(database_path('seeders/data/batches/uni-3-retag.json')), true);
        foreach ($retag as $item) {
            $this->addTags(Question::where('text', $item['text']), [...array_map(fn ($exam) => "exam-{$exam}", $item['exams']), 'exam-pattern']);
        }

        $categories = Category::whereIn('slug', ['english', 'analytical-reasoning'])->pluck('id');
        $this->addTags(Question::whereIn('category_id', $categories)->where('tags', 'like', '%"exam-giki"%'), ['exam-giki-management']);
    }

    private function addTags($query, array $add): void
    {
        $query->each(function (Question $question) use ($add) {
            $question->tags = array_values(array_unique([...($question->tags ?? []), ...$add]));
            $question->saveQuietly();
        });
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so nothing is removed.
    }
};
