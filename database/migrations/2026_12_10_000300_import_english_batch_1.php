<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds English batch 1 (original MCQs: more sentence correction, direct and indirect speech, synonyms, antonyms,
 * idioms and one-word substitutes, plus new topics: Tenses, Articles, Subject-Verb Agreement and
 * Commonly Confused Words). See App\Support\QuestionBatch.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('english-batch-1.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
