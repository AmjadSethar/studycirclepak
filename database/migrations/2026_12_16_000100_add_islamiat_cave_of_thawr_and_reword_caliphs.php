<?php

use App\Models\Question;
use App\Support\QuestionBatch;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds an Islamiat question on how long the Prophet (PBUH) and Hazrat Abu Bakr (RA) stayed in the Cave of Thawr,
 * and rewords "How many Khulafa-e-Rashideen were there?" so it also matches the English "Rightly Guided Caliphs".
 * The old question URL redirects to the new one, because the page redirects whenever the slug does not match.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('islamiat-additions-1.csv');

        Question::where('text', 'How many Khulafa-e-Rashideen were there?')
            ->update(['text' => 'How many Rightly Guided Caliphs (Khulafa-e-Rashideen) were there?']);
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so nothing is removed.
    }
};
