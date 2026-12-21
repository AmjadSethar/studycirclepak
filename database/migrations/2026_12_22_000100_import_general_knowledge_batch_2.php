<?php

use App\Support\QuestionBatch;
use App\Support\TemplateCopies;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds General Knowledge batch 2 (440 original MCQs: capitals and currencies, world geography and history,
 * books, inventions, international organisations, abbreviations, sports, firsts and personalities).
 * See App\Support\QuestionBatch for how batches work.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('general-knowledge-batch-2.csv');
        TemplateCopies::refresh();
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
