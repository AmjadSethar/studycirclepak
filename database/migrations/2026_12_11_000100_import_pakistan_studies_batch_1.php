<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Pakistan Studies batch 1 (original MCQs: more Pakistan Movement and post-1947 history, plus three new
 * CSS/PMS topics: Constitution of Pakistan, Foreign Policy of Pakistan, and Economy & Agriculture).
 * See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('pakistan-studies-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
