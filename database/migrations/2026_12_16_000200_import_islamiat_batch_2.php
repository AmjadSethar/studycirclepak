<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Islamiat batch 2: original MCQs aimed mainly at the two newer topics (Muslim Scholars & Thinkers,
 * Islamic Systems & Human Rights), plus specific facts for the other topics. Checked against the whole bank,
 * including reworded duplicates. See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('islamiat-batch-2.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
