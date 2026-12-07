<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Current Affairs batch 2 (33 MCQs on July–December 2026 events, researched with web search on
 * 7 December 2026; only facts that several sources agreed on). See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('current-affairs-batch-2.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
