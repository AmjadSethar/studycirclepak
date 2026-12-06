<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\Subject;
use App\Support\QuestionImporter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Law preparation content: the "Law" category and its subjects, the LAT / Law-GAT exam entry,
 * law practice & mock tests, and the original law MCQ bank (data/law-mcqs.csv).
 * Safe to run more than once: existing rows are kept and duplicate questions are skipped.
 *
 *   php artisan db:seed --class=LawContentSeeder
 */
class LawContentSeeder extends Seeder
{
    public const SUBJECTS = [
        'Constitutional Law', 'Criminal Law (PPC)', 'Criminal Procedure (CrPC)', 'Civil Procedure (CPC)',
        'Law of Contract', 'Law of Evidence (Qanun-e-Shahadat)', 'Law of Torts', 'Jurisprudence',
        'Islamic Jurisprudence & Family Law', 'International Law', 'Legal Maxims & Terminology', 'Legal Reasoning',
    ];

    public function run(): void
    {
        $law = Category::firstOrCreate(['slug' => 'law'], [
            'name' => 'Law',
            'description' => 'LAT, Law-GAT and LLB preparation: constitution, criminal and civil law, contract, evidence, jurisprudence and legal reasoning.',
            'icon' => 'Gavel',
            'color' => 'indigo',
        ]);

        foreach (self::SUBJECTS as $name) {
            Subject::firstOrCreate(['category_id' => $law->id, 'name' => $name], ['slug' => Str::slug($name)]);
        }

        $exam = Exam::firstOrCreate(['slug' => 'law-tests'], [
            'name' => 'Law Tests (LAT & Law-GAT)',
            'organization' => 'HEC / Educational Testing Council',
            'description' => 'Law Admission Test (LAT) for LLB admission and the Law Graduate Assessment Test (Law-GAT) required for enrolment as an advocate.',
            'icon' => 'Gavel',
            'category_tags' => ['Law', 'English', 'General Knowledge', 'Islamiat', 'Pakistan Studies'],
            'job_count' => 0,
            'applicants' => 'LLB students & graduates',
            'status' => 'Open',
        ]);

        $tests = [
            ['law-gat-full-length-mock', 'Law-GAT Full-Length Mock', 'A 100-question, 2-hour simulation of the Law-GAT covering every major LLB subject.', 100, 120, 'Mixed', 'Mock'],
            ['law-gat-mock-test', 'Law-GAT Mock Test', 'A 50-question timed mock across constitutional, criminal, civil, contract, evidence and Islamic law.', 50, 60, 'Mixed', 'Mock'],
            ['lat-legal-aptitude-practice', 'LAT Legal Aptitude Practice', 'Easy law questions on legal maxims, terminology and principle–fact reasoning for LAT candidates.', 20, 20, 'Easy', 'Practice'],
            ['law-core-concepts-practice', 'Law Core Concepts Practice', 'Medium-level questions on key sections, doctrines and landmark cases from the LLB syllabus.', 25, 30, 'Medium', 'Practice'],
            ['law-advanced-challenge', 'Law Advanced Challenge', 'Hard questions on section numbers, landmark judgments and jurisprudence for final Law-GAT revision.', 15, 20, 'Hard', 'Practice'],
        ];
        foreach ($tests as [$slug, $title, $description, $count, $minutes, $difficulty, $kind]) {
            PracticeTest::firstOrCreate(['slug' => $slug], [
                'title' => $title, 'description' => $description, 'category_id' => $law->id,
                'question_count' => $count, 'duration_minutes' => $minutes, 'difficulty' => $difficulty,
                'attempts' => 0, 'rating' => 4.5, 'kind' => $kind, 'exam_id' => $exam->id,
            ]);
        }

        // LAT mock: mirrors the LAT's MCQ sections by drawing from the general categories.
        // (Urdu, 10 marks, is left out until an Urdu category exists; the essay and personal statement are written.)
        $latMix = [
            ['category' => 'english', 'count' => 20],
            ['category' => 'general-knowledge', 'count' => 20],
            ['category' => 'islamiat', 'count' => 10],
            ['category' => 'pakistan-studies', 'count' => 10],
            ['category' => 'mathematics', 'count' => 5],
        ];
        $english = Category::where('slug', 'english')->first();
        if ($english && Category::whereIn('slug', array_column($latMix, 'category'))->count() === count($latMix)) {
            PracticeTest::updateOrCreate(['slug' => 'lat-mock-test'], [
                'title' => 'LAT Mock Test (MCQ Sections)',
                'description' => 'A timed mock of the LAT MCQ paper: English, General Knowledge, Islamic Studies, Pakistan Studies and Mathematics, in the official proportions.',
                'category_id' => $english->id, 'category_mix' => $latMix, 'question_count' => array_sum(array_column($latMix, 'count')),
                'duration_minutes' => 60, 'difficulty' => 'Mixed', 'kind' => 'Mock', 'exam_id' => $exam->id,
            ]);
        }

        // law-mcqs.csv: the original law bank; law-topics-mcqs.csv: 100+ questions per law topic (added December 2026).
        foreach (['law-mcqs.csv', 'law-topics-mcqs.csv'] as $file) {
            $report = (new QuestionImporter())->import(database_path("seeders/data/{$file}"));
            $this->command?->info("{$file}: imported {$report['imported']}, duplicates skipped {$report['duplicates']}, errors " . count($report['errors']));
            foreach ($report['errors'] as $line => $message) {
                $this->command?->warn("Line {$line}: {$message}");
            }
        }
    }
}
