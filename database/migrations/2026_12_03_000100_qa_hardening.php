<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fixes from the December 2026 QA audit:
 *  - users.last_active_on        → daily streak tracking
 *  - question_submissions.question_id → an approved submission points at the question it published
 *  - subjects (category_id, slug) unique → no ambiguous topic URLs
 *  - questions (category_id, subject, status) index → topic/question/practice lookups
 *  - payments.user_id nullable + nullOnDelete → revenue history survives account deletion
 *  - test_results.ranked         → only server-verified timed tests count toward the leaderboard/XP
 *  - question_reports            → the "Report" button on every question
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('last_active_on')->nullable()->after('streak');
        });

        Schema::table('question_submissions', function (Blueprint $table) {
            $table->foreignId('question_id')->nullable()->after('status')->constrained()->nullOnDelete();
        });
        // Link already-approved submissions to the question they created (same text, same category name).
        DB::statement("
            UPDATE question_submissions s
            JOIN categories c ON c.name = s.category
            JOIN (SELECT MIN(id) id, category_id, text FROM questions GROUP BY category_id, text) q
              ON q.category_id = c.id AND q.text = s.question
            SET s.question_id = q.id
            WHERE s.status = 'Approved'
        ");

        Schema::table('subjects', function (Blueprint $table) {
            $table->unique(['category_id', 'slug']);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->index(['category_id', 'subject', 'status']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->string('customer_name')->nullable()->after('user_id'); // snapshot kept after the user is deleted
        });
        DB::statement('UPDATE payments p JOIN users u ON u.id = p.user_id SET p.customer_name = u.name');

        Schema::table('test_results', function (Blueprint $table) {
            $table->boolean('ranked')->default(true)->after('time_taken_seconds');
            $table->index(['ranked', 'taken_at']);
        });

        Schema::create('question_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason', 40);
            $table->text('details')->nullable();
            $table->string('status', 20)->default('Open'); // Open | Resolved | Dismissed
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_reports');
        Schema::table('test_results', function (Blueprint $table) {
            $table->dropIndex(['ranked', 'taken_at']);
            $table->dropColumn('ranked');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('customer_name');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
        Schema::table('questions', function (Blueprint $table) {
            // MySQL dropped the FK's own category_id index when the composite was added; restore it first.
            if (! Schema::hasIndex('questions', 'questions_category_id_foreign')) {
                $table->index('category_id', 'questions_category_id_foreign');
            }
            $table->dropIndex(['category_id', 'subject', 'status']);
        });
        Schema::table('subjects', function (Blueprint $table) {
            if (! Schema::hasIndex('subjects', 'subjects_category_id_foreign')) {
                $table->index('category_id', 'subjects_category_id_foreign');
            }
            $table->dropUnique(['category_id', 'slug']);
        });
        Schema::table('question_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('question_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_active_on');
        });
    }
};
