<?php

use App\Support\TemplateCopies;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Flags calculation questions that differ from 2+ others only by their numbers (see App\Support\TemplateCopies).
 * Flagged pages are noindex and left out of the sitemaps; the questions stay on the site and in tests.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->boolean('is_template_copy')->default(false)->index();
        });

        TemplateCopies::refresh();
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex(['is_template_copy']);
            $table->dropColumn('is_template_copy');
        });
    }
};
