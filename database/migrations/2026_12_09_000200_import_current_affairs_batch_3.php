<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Current Affairs batch 3 (37 MCQs on Pakistan office holders: remaining federal ministers, ministers of state,
 * advisers, police chiefs and judges). Researched on 9 December 2026; cabinet facts follow the Cabinet Division
 * list dated 13 October 2026. See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('current-affairs-batch-3.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
