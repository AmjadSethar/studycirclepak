<?php

use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Original MCQs that answer searches Google already sends to the site (Search Console, December 2026):
 * the journey to Taif, the hadith "The best of you are those who learn the Quran and teach it", the letters
 * sent to rulers after the Treaty of Hudaybiyyah, 300 in other number bases, and a standard deck of cards.
 * Questions the bank already had (who went with the Prophet to Taif, completing the hadith, 52 cards) were not added again.
 */
return new class extends Migration
{
    public function up(): void
    {
        // One call per file: QuestionBatchTest checks that every batch file is named in a migration.
        QuestionBatch::import('search-1-islamiat.csv');
        QuestionBatch::import('search-1-computer-science.csv');
        QuestionBatch::import('search-1-mathematics.csv');
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
