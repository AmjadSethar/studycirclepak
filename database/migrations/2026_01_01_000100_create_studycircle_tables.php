<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description');
            $table->string('icon', 50);
            $table->string('color', 20);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->timestamps();
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('organization');
            $table->text('description');
            $table->string('icon', 50);
            $table->json('category_tags');
            $table->unsignedInteger('job_count')->default(0);
            $table->string('applicants', 50);
            $table->string('status', 10)->default('Open'); // Open | Closed
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');
            $table->char('correct_answer', 1); // A | B | C | D
            $table->text('explanation');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('subject');
            $table->string('topic');
            $table->string('difficulty', 10); // Easy | Medium | Hard
            $table->string('source');
            $table->unsignedSmallInteger('year');
            $table->json('tags');
            $table->string('status', 20)->default('Pending'); // Pending | Approved | Rejected | Needs Revision
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name'); // display-name snapshot, kept if the author is deleted
            $table->unsignedInteger('times_answered')->default(0);
            $table->unsignedInteger('times_correct')->default(0);
            $table->timestamps();

            $table->index(['status', 'category_id']);
            $table->index('subject');
            $table->index('difficulty');
        });

        Schema::create('practice_tests', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('question_count');
            $table->unsignedInteger('duration_minutes');
            $table->string('difficulty', 10); // Easy | Medium | Hard | Mixed
            $table->unsignedInteger('attempts')->default(0);
            $table->float('rating')->default(4.5);
            $table->string('kind', 10)->index(); // Practice | Mock
            $table->foreignId('exam_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // ULID primary key: anonymous results are viewable by link, so ids must not be guessable.
        Schema::create('test_results', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('test_id')->nullable()->constrained('practice_tests')->nullOnDelete();
            $table->string('test_title');
            $table->timestamp('taken_at')->useCurrent()->index();
            $table->unsignedInteger('score');
            $table->unsignedInteger('total_questions');
            $table->unsignedInteger('correct');
            $table->unsignedInteger('incorrect');
            $table->unsignedInteger('skipped');
            $table->unsignedInteger('accuracy');
            $table->unsignedInteger('time_taken_seconds');
        });

        Schema::create('subject_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('test_result_id')->constrained('test_results')->cascadeOnDelete();
            $table->string('subject');
            $table->unsignedInteger('correct');
            $table->unsignedInteger('total');
            $table->unsignedInteger('accuracy');
        });

        Schema::create('question_submissions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');
            $table->char('correct_answer', 1);
            $table->text('explanation');
            $table->string('category');
            $table->string('subject');
            $table->string('difficulty', 10);
            $table->string('source');
            $table->unsignedSmallInteger('year');
            $table->string('status', 20)->default('Pending');
            $table->foreignId('submitted_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('submitted_at')->useCurrent();
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('description');
            $table->string('icon', 50);
        });

        Schema::create('bookmarks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['user_id', 'question_id']);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // submission | user | test | payment
            $table->text('message');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('timestamp')->useCurrent();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('StudyCirclePak');
            $table->string('tagline')->default('Practice Smarter. Prepare Better. Get Ahead.');
            $table->string('support_email')->default('support@studycirclepak.com');
            $table->text('about_text');
            $table->boolean('maintenance_mode')->default(false);
            $table->boolean('allow_registration')->default(true);
            $table->boolean('allow_submissions')->default(true);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan');
            $table->unsignedInteger('amount');
            $table->string('status', 20)->default('Paid'); // Paid | Refunded | Failed
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'site_settings', 'activity_logs', 'bookmarks', 'badges', 'question_submissions',
            'subject_breakdowns', 'test_results', 'practice_tests', 'questions', 'exams', 'subjects', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
