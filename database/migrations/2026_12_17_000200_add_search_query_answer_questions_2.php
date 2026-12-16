<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Second batch of original MCQs for searches in Search Console (top 250 queries, December 2026) that no question
 * answered exactly: where the Quran names Makkah, Windows File History, 12 in binary, the Word Design tab, two pipes
 * filling a tank, Fahrenheit and Celsius conversions, the 220 − age heart-rate rule, the father of auditing and the
 * year of the Kashmir earthquake. Nearly every other query already had a question worded almost the same way.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('search-2-islamiat.csv');
        QuestionBatch::import('search-2-computer-science.csv');
        QuestionBatch::import('search-2-mathematics.csv');
        QuestionBatch::import('search-2-everyday-science.csv');
        QuestionBatch::import('search-2-auditing.csv');
        QuestionBatch::import('search-2-pakistan-studies.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
