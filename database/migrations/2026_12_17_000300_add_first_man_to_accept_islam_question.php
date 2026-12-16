<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds "Who was the first man to accept Islam?", worded as people search for it, with an explanation that also
 * names the first person, child and freed slave to believe. The bank already asks about the first adult man,
 * the first child and the first freed slave separately.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('search-3-islamiat.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
