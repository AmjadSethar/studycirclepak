<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional multi-category draw for a test, as an ordered list:
     * [{"category": "english", "count": 20}, {"category": "general-knowledge", "count": 20}].
     * When set, the test pulls that many questions from each category (in that order) instead of
     * using category_id alone; category_id remains the "primary" category for listings and filters.
     */
    public function up(): void
    {
        Schema::table('practice_tests', function (Blueprint $table) {
            $table->json('category_mix')->nullable()->after('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('practice_tests', function (Blueprint $table) {
            $table->dropColumn('category_mix');
        });
    }
};
