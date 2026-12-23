<?php

use App\Support\QuestionBatch;
use App\Support\TemplateCopies;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds Everyday Science batch 2 (236 original MCQs: food science, first aid and safety, physics and chemistry
 * of daily life, the human body, diseases, nutrition, units, technology, environment and space).
 * See App\Support\QuestionBatch for how batches work.
 */
return new class extends Migration
{
    public function up(): void
    {
        QuestionBatch::import('everyday-science-batch-2.csv');
        TemplateCopies::refresh();
    }

    public function down(): void
    {
        // Questions may already have attempts and bookmarks, so they are not removed automatically.
    }
};
