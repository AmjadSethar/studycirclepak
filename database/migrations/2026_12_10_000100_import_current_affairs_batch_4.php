<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Current Affairs batch 4 (40 MCQs: current foreign ministers, ambassadors to Pakistan and Pakistan's envoys
 * abroad). Researched on 10 December 2026; only office holders confirmed by 2026 sources. See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('current-affairs-batch-4.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
