<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Islamiat batch 1 (original MCQs across all twelve Islamiat topics, plus two new CSS/PMS topics:
 * Islamic Systems & Human Rights and Muslim Scholars & Thinkers). See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('islamiat-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
