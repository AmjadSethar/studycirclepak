<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Verbal Reasoning batch 1 (original MCQs: more analogies, classification, alphabet and dictionary order,
 * logical sequences and statement questions, plus new topics: Statements & Assumptions, Cause & Effect,
 * Course of Action, Essential Part and Word Formation). Puzzle answers were computed, not typed.
 * See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('verbal-reasoning-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
