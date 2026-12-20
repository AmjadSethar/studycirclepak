<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Exam;
use App\Models\Payment;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\QuestionSubmission;
use App\Models\SiteSetting;
use App\Models\Subject;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeds the same demo content the Node/Prisma version shipped with (exported from src/data/*.ts
 * into database/seeders/data/*.json).
 *
 * Local/testing: also seeds demo people (admin@studycircle.com, ahmed@example.com and other sample members),
 * sample payments, test history, submissions and activity. Their passwords are in this file — never use them live.
 *
 * Production (APP_ENV=production): only the question bank, categories, topics, exams and tests are seeded,
 * plus ONE admin taken from ADMIN_EMAIL / ADMIN_PASSWORD (required). No demo people or fake payments.
 */
class DatabaseSeeder extends Seeder
{
    private function data(string $name): array
    {
        return json_decode(file_get_contents(__DIR__ . "/data/{$name}.json"), true);
    }

    public function run(): void
    {
        // ---------- Categories ----------
        $categoryIdByMockId = [];
        foreach ($this->data('categories') as $c) {
            $categoryIdByMockId[$c['id']] = Category::create([
                'slug' => $c['slug'], 'name' => $c['name'], 'description' => $c['description'], 'icon' => $c['icon'], 'color' => $c['color'],
            ])->id;
        }

        // ---------- Subjects ----------
        foreach ($this->data('subjects') as $s) {
            if (isset($categoryIdByMockId[$s['categoryId']])) {
                Subject::create(['category_id' => $categoryIdByMockId[$s['categoryId']], 'name' => $s['name'], 'slug' => $s['slug']]);
            }
        }

        // ---------- Exams ----------
        $examIdBySlug = [];
        foreach ($this->data('exams') as $e) {
            $examIdBySlug[$e['slug']] = Exam::create([
                'slug' => $e['slug'], 'name' => $e['name'], 'organization' => $e['organization'], 'description' => $e['description'],
                'icon' => $e['icon'], 'category_tags' => $e['categoryTags'], 'job_count' => $e['jobCount'], 'applicants' => $e['applicants'],
                'status' => $e['status'] ?? 'Open',
            ])->id;
        }

        // ---------- Users ----------
        $withDemo = ! app()->isProduction();
        if (! $withDemo) {
            $email = (string) config('app.seed_admin.email');
            $password = (string) config('app.seed_admin.password');
            if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
                throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters) in .env before seeding production.');
            }
            User::create(['name' => config('app.seed_admin.name'), 'email' => strtolower($email), 'password' => $password, 'role' => 'Admin']);
        }

        if ($withDemo) {
        $admin = User::create([
            'name' => 'StudyCirclePak Admin', 'email' => 'admin@studycircle.com', 'password' => 'admin123',
            'role' => 'Admin', 'membership' => 'Pro', 'avatar_color' => 'violet',
        ]);

        $mockCurrent = $this->data('currentUser');
        $demo = User::create([
            'name' => $mockCurrent['name'], 'email' => 'ahmed@example.com', 'password' => 'password123', 'role' => 'Member',
            'membership' => $mockCurrent['membership'], 'avatar_color' => $mockCurrent['avatarColor'],
            'xp' => $mockCurrent['xp'], 'streak' => $mockCurrent['streak'], 'joined_at' => Carbon::parse($mockCurrent['joinedAt']),
        ]);

        $userByName = [$demo->name => $demo, $admin->name => $admin];
        $seedPassword = bcrypt('studycircle'); // hash once — all seeded members share it
        foreach ($this->data('adminUsers') as $u) {
            $user = new User([
                'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role'], 'status' => $u['status'],
                'membership' => $u['membership'], 'joined_at' => Carbon::parse($u['joinedAt']),
            ]);
            $user->setRawAttributes(array_merge($user->getAttributes(), ['password' => $seedPassword]));
            $user->save();
            $userByName[$u['name']] = $user;
        }

        // ---------- Payments (one "Pro Monthly" payment per Pro user) ----------
        foreach (collect($userByName)->filter(fn ($u) => $u->membership === 'Pro' && $u->id !== $demo->id)->unique('id') as $u) {
            Payment::create(['user_id' => $u->id, 'customer_name' => $u->name, 'plan' => 'Pro Monthly', 'amount' => 799, 'status' => 'Paid', 'created_at' => now()]);
        }
        } // end demo people

        // ---------- Site settings ----------
        SiteSetting::current();

        // ---------- Questions ----------
        foreach ($this->data('questions') as $q) {
            if (! isset($categoryIdByMockId[$q['categoryId']])) {
                continue;
            }
            Question::create([
                'text' => $q['text'], 'option_a' => $q['options']['A'], 'option_b' => $q['options']['B'],
                'option_c' => $q['options']['C'], 'option_d' => $q['options']['D'], 'correct_answer' => $q['correctAnswer'],
                'explanation' => $q['explanation'], 'category_id' => $categoryIdByMockId[$q['categoryId']],
                'subject' => $q['subject'], 'topic' => $q['topic'], 'difficulty' => $q['difficulty'], 'source' => $q['source'],
                'year' => $q['year'], 'tags' => $q['tags'], 'status' => $q['status'], 'created_by_name' => $q['createdBy'],
                'created_at' => Carbon::parse($q['createdAt']), 'updated_at' => Carbon::parse($q['updatedAt']),
                'times_answered' => $q['timesAnswered'], 'times_correct' => $q['timesCorrect'],
            ]);
        }

        // Original StudyCirclePak MCQs (same CSV format as the admin importer)
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/original-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/english-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/english-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/mathematics-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/general-knowledge-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/pakistan-studies-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/islamiat-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/everyday-science-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/computer-science-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/analytical-reasoning-topics-mcqs.csv'));
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/verbal-reasoning-topics-mcqs.csv'));
        // Time-sensitive: questions are phrased "As of December 2026" and tagged "as-of-2026-12" so they can be found and updated.
        (new \App\Support\QuestionImporter())->import(database_path('seeders/data/current-affairs-topics-mcqs.csv'));
        // Newer batches (database/seeders/data/batches); on the live site each one is added by its own migration.
        \App\Support\QuestionBatch::importAll();

        // ---------- Practice / mock tests ----------
        $testIdByMockId = [];
        foreach ($this->data('tests') as $t) {
            if (! isset($categoryIdByMockId[$t['categoryId']])) {
                continue;
            }
            $testIdByMockId[$t['id']] = PracticeTest::create([
                'slug' => $t['slug'], 'title' => $t['title'], 'description' => $t['description'],
                'category_id' => $categoryIdByMockId[$t['categoryId']], 'question_count' => $t['questionCount'],
                'duration_minutes' => $t['durationMinutes'], 'difficulty' => $t['difficulty'], 'attempts' => $t['attempts'],
                'rating' => $t['rating'], 'kind' => $t['kind'],
                'exam_id' => isset($t['examSlug']) ? ($examIdBySlug[$t['examSlug']] ?? null) : null,
            ])->id;
        }

        // ---------- Test history for the demo user ----------
        foreach ($withDemo ? $this->data('testHistory') : [] as $r) {
            $result = TestResult::create([
                'user_id' => $demo->id, 'test_id' => $testIdByMockId[$r['testId']] ?? null, 'test_title' => $r['testTitle'],
                'taken_at' => Carbon::parse($r['takenAt']), 'score' => $r['score'], 'total_questions' => $r['totalQuestions'],
                'correct' => $r['correct'], 'incorrect' => $r['incorrect'], 'skipped' => $r['skipped'],
                'accuracy' => $r['accuracy'], 'time_taken_seconds' => $r['timeTakenSeconds'],
            ]);
            $result->subjectBreakdown()->createMany(array_map(
                fn ($s) => ['subject' => $s['subject'], 'correct' => $s['correct'], 'total' => $s['total'], 'accuracy' => $s['accuracy']],
                $r['subjectBreakdown'],
            ));
        }

        // ---------- Badges ----------
        foreach ($this->data('achievements') as $b) {
            Badge::create(['key' => preg_replace('/^badge-/', '', $b['id']), 'name' => $b['name'], 'description' => $b['description'], 'icon' => $b['icon']]);
        }

        // ---------- Question submissions ----------
        foreach ($withDemo ? $this->data('submissions') : [] as $s) {
            $submitter = $userByName[$s['submittedBy']] ?? $demo;
            QuestionSubmission::create([
                'question' => $s['question'], 'option_a' => $s['options']['A'], 'option_b' => $s['options']['B'],
                'option_c' => $s['options']['C'], 'option_d' => $s['options']['D'], 'correct_answer' => $s['correctAnswer'],
                'explanation' => $s['explanation'], 'category' => $s['category'], 'subject' => $s['subject'],
                'difficulty' => $s['difficulty'], 'source' => $s['source'], 'year' => $s['year'], 'status' => $s['status'],
                'submitted_by_id' => $submitter->id, 'submitted_at' => Carbon::parse($s['submittedAt']),
            ]);
        }

        // ---------- Activity log ----------
        foreach ($withDemo ? $this->data('activity') : [] as $a) {
            $mentioned = collect(array_keys($userByName))->first(fn ($name) => str_contains($a['message'], $name));
            ActivityLog::create([
                'type' => $a['type'], 'message' => $a['message'], 'timestamp' => Carbon::parse($a['timestamp']),
                'user_id' => $mentioned ? $userByName[$mentioned]->id : null,
            ]);
        }

        // ---------- Law preparation (category, LAT / Law-GAT tests, law MCQs) ----------
        $this->call(LawContentSeeder::class);

        // ---------- Physics, Chemistry, Biology, Pedagogy, Urdu ----------
        $this->call(SciencesUrduSeeder::class);
        $this->call(SocialSciencesSeeder::class);
        $this->call(ManagementSeeder::class);
        $this->call(SpecialistSubjectsSeeder::class);
        $this->call(EngineeringSeeder::class);

        // ---------- CSS / FPSC / PMS / NTS / SPSC exams and their tests ----------
        // The migration runs before seeding on a fresh database, when the categories don't exist yet,
        // so it skips every test. Running it again now creates them (it is idempotent: updateOrCreate).
        (require database_path('migrations/2026_12_11_000300_add_commission_exams_and_tests.php'))->up();
        (require database_path('migrations/2026_12_13_000200_add_hat_exam_and_tests.php'))->up();
        // Same reason: the exam tags it adds to existing questions need those questions to exist first.
        (require database_path('migrations/2026_12_11_000400_add_exam_pattern_questions.php'))->up();
        (require database_path('migrations/2026_12_11_000500_add_exam_pattern_questions_round_2.php'))->up();
        (require database_path('migrations/2026_12_11_000600_add_exam_pattern_questions_round_3.php'))->up();
        (require database_path('migrations/2026_12_11_000700_retire_duplicate_exam_pattern_questions.php'))->up();
        (require database_path('migrations/2026_12_11_000900_add_exam_pattern_questions_round_4.php'))->up();
        (require database_path('migrations/2026_12_13_000300_add_hat_practice_questions.php'))->up();
        (require database_path('migrations/2026_12_13_000400_add_gre_exam_tests_and_questions.php'))->up();
        (require database_path('migrations/2026_12_14_000100_add_gre_practice_questions_batch_2.php'))->up();
        (require database_path('migrations/2026_12_14_000200_add_hat_practice_questions_batch_2.php'))->up();
        (require database_path('migrations/2026_12_16_000300_add_university_admission_tests.php'))->up();
        (require database_path('migrations/2026_12_16_000400_add_giki_and_nust_practice_questions.php'))->up();
        (require database_path('migrations/2026_12_16_000500_add_fast_and_uet_practice_questions.php'))->up();
        (require database_path('migrations/2026_12_16_000600_add_giki_management_sciences_questions.php'))->up();
        // Has an auditing file, and that category only exists after ManagementSeeder.
        (require database_path('migrations/2026_12_17_000200_add_search_query_answer_questions_2.php'))->up();
        (require database_path('migrations/2026_12_11_001000_expand_short_explanations_batch_1.php'))->up();
        (require database_path('migrations/2026_12_11_001100_expand_short_explanations_batch_2.php'))->up();
        (require database_path('migrations/2026_12_11_001200_expand_short_explanations_batch_3.php'))->up();
        (require database_path('migrations/2026_12_11_001300_expand_short_explanations_batch_4.php'))->up();
        (require database_path('migrations/2026_12_11_001400_expand_short_explanations_batch_5.php'))->up();
        (require database_path('migrations/2026_12_11_001500_expand_short_explanations_batch_6.php'))->up();
        (require database_path('migrations/2026_12_11_001600_expand_short_explanations_batch_7.php'))->up();
        (require database_path('migrations/2026_12_11_001700_expand_short_explanations_batch_8.php'))->up();
        (require database_path('migrations/2026_12_11_001800_expand_short_explanations_batch_9.php'))->up();
        (require database_path('migrations/2026_12_11_001900_expand_short_explanations_batch_10.php'))->up();
        (require database_path('migrations/2026_12_17_000400_expand_short_explanations_batch_11.php'))->up();
        (require database_path('migrations/2026_12_17_000500_expand_short_explanations_batch_12.php'))->up();
        (require database_path('migrations/2026_12_18_000100_expand_short_explanations_batch_13.php'))->up();
        (require database_path('migrations/2026_12_18_000200_expand_short_explanations_batch_14.php'))->up();
        (require database_path('migrations/2026_12_18_000300_expand_short_explanations_batch_15.php'))->up();
        (require database_path('migrations/2026_12_18_000400_expand_short_explanations_batch_16.php'))->up();
        // After the explanation batches, which match questions by their original text.
        (require database_path('migrations/2026_12_16_000100_add_islamiat_cave_of_thawr_and_reword_caliphs.php'))->up();

        // Last, once every question is in: flag the numbers-only template copies (noindex, not in the sitemaps).
        \App\Support\TemplateCopies::refresh();
    }
}
