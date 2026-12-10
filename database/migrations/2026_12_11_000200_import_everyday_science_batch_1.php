<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Everyday Science batch 1 (original applied "why does this happen" MCQs across the existing topics, plus two
 * new topics: Food Science and First Aid & Safety). See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('everyday-science-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
