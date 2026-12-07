<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds General Knowledge batch 1 (383 original MCQs) to the live question bank.
 * See App\Support\QuestionBatch for how batches work.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('general-knowledge-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
