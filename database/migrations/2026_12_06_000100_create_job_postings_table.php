<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Individual job advertisements (e.g. "FPSC Assistant Director, 25 posts, last date 30 Dec").
 * Each posting can be linked to an exam group (Government Jobs, Police Tests, ...) so its page
 * can point candidates to the matching mock tests. Named job_postings because Laravel's queue
 * already uses the "jobs" table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('organization');
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            $table->string('testing_agency', 100)->nullable();
            $table->unsignedInteger('posts')->nullable();
            $table->string('pay_scale', 100)->nullable();
            $table->string('qualification', 500)->nullable();
            $table->string('age_limit', 100)->nullable();
            $table->string('location', 255)->nullable();
            $table->date('posted_on');
            $table->date('last_date')->nullable();
            $table->string('apply_url', 500)->nullable();
            $table->string('advertisement_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 10)->default('Open'); // Open | Closed (also closed automatically after last_date)
            $table->timestamps();

            $table->index(['status', 'last_date']);
            $table->index('posted_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
