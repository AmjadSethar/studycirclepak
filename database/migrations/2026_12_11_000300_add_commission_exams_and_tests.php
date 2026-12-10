<?php

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds the five most-searched commission / testing-service exams (CSS, FPSC, PMS, NTS, SPSC) as exam groups, each with
 * 4–5 tests whose sections follow the published paper patterns:
 *  - CSS MPT: 200 MCQs — English 50, General Ability (maths + reasoning) 60, General Knowledge (everyday science,
 *    current affairs, Pakistan affairs) 50, Islamic Studies 20, Urdu 20.
 *  - FPSC general recruitment (MCQ-only since Sept 2025): English 20 + general ability 80 (GK, everyday science,
 *    arithmetic, current affairs, Pakistan affairs and Islamic studies).
 *  - PPSC PMS screening: one 100-mark general-ability MCQ paper.
 *  - NTS GAT General: 100 MCQs in 120 minutes, verbal / quantitative / analytical in category-specific proportions.
 *  - SPSC CCE screening: English, Pakistan affairs, current affairs, everyday science, Islamiat and general ability
 *    (newer 200-MCQ format and the older 100-MCQ format).
 * Mixed tests draw each section from the matching category (see PracticeTest::drawQuestions()).
 */
return new class extends Migration
{
    private const EXAMS = [
        'css' => ['CSS (Central Superior Services)', 'FPSC — CSS Competitive Exam', 'Trophy',
            'MCQ-based Preliminary Test (MPT) and the MCQ parts of the CSS compulsory papers: English, general ability, general knowledge, Islamic studies and Urdu.',
            ['English', 'Current Affairs', 'Pakistan Studies', 'Islamiat', 'Everyday Science', 'Mathematics'], 'CSS aspirants'],
        'fpsc' => ['FPSC Recruitment Tests', 'Federal Public Service Commission', 'Landmark',
            'MCQ-based tests for federal posts from BPS-16 to BPS-21: English plus general ability, current affairs, Pakistan affairs, Islamic studies and basic arithmetic.',
            ['English', 'General Knowledge', 'Current Affairs', 'Pakistan Studies', 'Islamiat', 'Mathematics'], 'Federal job applicants'],
        'pms' => ['PMS (Provincial Management Service)', 'PPSC — Punjab Public Service Commission', 'Flag',
            'PMS screening test and compulsory-subject MCQs for the Punjab Provincial Management Service, plus PPSC general-ability tests.',
            ['English', 'General Knowledge', 'Pakistan Studies', 'Current Affairs', 'Islamiat', 'Everyday Science'], 'PMS & PPSC aspirants'],
        'nts' => ['NTS Tests (GAT & Recruitment)', 'National Testing Service', 'Target',
            'NTS GAT General for MS/MPhil admission and NTS recruitment tests: verbal, quantitative and analytical reasoning plus general knowledge.',
            ['English', 'Verbal Reasoning', 'Mathematics', 'Analytical Reasoning', 'General Knowledge'], 'Graduates & job seekers'],
        'spsc' => ['SPSC (Sindh Public Service Commission)', 'Sindh Public Service Commission', 'Medal',
            'Combined Competitive Examination (CCE) screening test and SPSC recruitment MCQs: English, Pakistan affairs, current affairs, everyday science and Islamiat.',
            ['English', 'Pakistan Studies', 'Current Affairs', 'Everyday Science', 'Islamiat'], 'CCE & Sindh job applicants'],
    ];

    /** exam slug => [test slug, title, description, minutes, difficulty, kind, [category slug => count, ...]] */
    private const TESTS = [
        'css' => [
            ['css-mpt-full-length-mock', 'CSS MPT Full-Length Mock (200 MCQs)', 'A full simulation of the CSS MCQ-based Preliminary Test: English 50, General Ability 60, General Knowledge 50, Islamic Studies 20 and Urdu 20.',
                180, 'Mixed', 'Mock', ['english' => 50, 'mathematics' => 30, 'analytical-reasoning' => 30, 'everyday-science' => 17, 'current-affairs' => 17, 'pakistan-studies' => 16, 'islamiat' => 20, 'urdu' => 20]],
            ['css-mpt-half-length-mock', 'CSS MPT Half-Length Mock (100 MCQs)', 'Half of the MPT in the same proportions, for a 90-minute timed sitting.',
                90, 'Mixed', 'Mock', ['english' => 25, 'mathematics' => 15, 'analytical-reasoning' => 15, 'everyday-science' => 9, 'current-affairs' => 8, 'pakistan-studies' => 8, 'islamiat' => 10, 'urdu' => 10]],
            ['css-compulsory-papers-mcqs', 'CSS Compulsory Papers MCQ Practice', 'MCQs from the compulsory papers: English, General Science & Ability, Current Affairs, Pakistan Affairs and Islamic Studies — 20 from each.',
                120, 'Mixed', 'Practice', ['english' => 20, 'everyday-science' => 20, 'current-affairs' => 20, 'pakistan-studies' => 20, 'islamiat' => 20]],
            ['css-english-practice', 'CSS English Grammar & Vocabulary Practice', 'Grammar, vocabulary, sentence correction and usage at CSS level.',
                40, 'Medium', 'Practice', ['english' => 40]],
            ['css-general-ability-practice', 'CSS General Ability Practice (Maths & Reasoning)', 'Arithmetic, algebra, geometry and logical reasoning, as in the MPT General Ability section.',
                50, 'Mixed', 'Practice', ['mathematics' => 20, 'analytical-reasoning' => 20]],
        ],
        'fpsc' => [
            ['fpsc-recruitment-mock', 'FPSC General Recruitment Mock (100 MCQs)', 'English 20 plus 80 general-ability MCQs: general knowledge, current affairs, Pakistan affairs, Islamic studies, everyday science and basic arithmetic.',
                90, 'Mixed', 'Mock', ['english' => 20, 'general-knowledge' => 15, 'current-affairs' => 15, 'pakistan-studies' => 15, 'islamiat' => 10, 'everyday-science' => 10, 'mathematics' => 15]],
            ['fpsc-quick-mock', 'FPSC Quick Mock (50 MCQs)', 'A 45-minute version of the FPSC MCQ test in the same proportions.',
                45, 'Mixed', 'Mock', ['english' => 10, 'general-knowledge' => 8, 'current-affairs' => 8, 'pakistan-studies' => 7, 'islamiat' => 5, 'everyday-science' => 5, 'mathematics' => 7]],
            ['fpsc-english-part-1', 'FPSC English (Part-I) Practice', 'Grammar usage and sentence structure, as tested in Part-I of FPSC MCQ papers.',
                20, 'Medium', 'Practice', ['english' => 20]],
            ['fpsc-basic-arithmetic', 'FPSC Basic Arithmetic Practice', 'Ratios, percentages, averages and basic algebra from the FPSC general-ability syllabus.',
                30, 'Medium', 'Practice', ['mathematics' => 25]],
        ],
        'pms' => [
            ['pms-screening-mock', 'PMS Screening Test Mock (100 MCQs)', 'A 90-minute general-ability screening paper like PPSC\'s PMS test: English, general knowledge, current affairs, Pakistan affairs, Islamiat, everyday science and reasoning.',
                90, 'Mixed', 'Mock', ['english' => 20, 'general-knowledge' => 15, 'current-affairs' => 15, 'pakistan-studies' => 15, 'islamiat' => 10, 'everyday-science' => 10, 'mathematics' => 10, 'analytical-reasoning' => 5]],
            ['pms-compulsory-subjects-mcqs', 'PMS Compulsory Subjects MCQ Practice', 'MCQs from the PMS compulsory subjects: Pakistan affairs, current affairs, Islamiat and general science.',
                100, 'Mixed', 'Practice', ['pakistan-studies' => 25, 'current-affairs' => 25, 'islamiat' => 25, 'everyday-science' => 25]],
            ['ppsc-general-mcq-test', 'PPSC General MCQ Test (50 MCQs)', 'A short general-ability test like PPSC recruitment papers for lecturer, tehsildar and other posts.',
                45, 'Mixed', 'Mock', ['english' => 10, 'general-knowledge' => 10, 'current-affairs' => 8, 'pakistan-studies' => 8, 'islamiat' => 7, 'everyday-science' => 4, 'mathematics' => 3]],
            ['pms-pakistan-affairs-practice', 'PMS Pakistan Affairs Practice', 'Pakistan history, constitution, geography and economy at PMS level.',
                35, 'Medium', 'Practice', ['pakistan-studies' => 30]],
        ],
        'nts' => [
            ['nts-gat-general-arts-mock', 'NTS GAT General Mock — Arts & Social Sciences', '100 MCQs in 120 minutes: Verbal 50%, Quantitative 30%, Analytical 20%.',
                120, 'Mixed', 'Mock', ['english' => 30, 'verbal-reasoning' => 20, 'mathematics' => 30, 'analytical-reasoning' => 20]],
            ['nts-gat-general-business-mock', 'NTS GAT General Mock — Business & Engineering', '100 MCQs in 120 minutes: Verbal 35%, Quantitative 35%, Analytical 30%.',
                120, 'Mixed', 'Mock', ['english' => 20, 'verbal-reasoning' => 15, 'mathematics' => 35, 'analytical-reasoning' => 30]],
            ['nts-recruitment-mock', 'NTS Recruitment Test Mock (100 MCQs)', 'A job-test paper as used by NTS for government departments: English, general knowledge, current affairs, Pakistan studies, Islamiat, maths and reasoning.',
                90, 'Mixed', 'Mock', ['english' => 20, 'general-knowledge' => 20, 'current-affairs' => 10, 'pakistan-studies' => 10, 'islamiat' => 10, 'mathematics' => 15, 'analytical-reasoning' => 15]],
            ['nts-quantitative-practice', 'NTS Quantitative Reasoning Practice', 'Arithmetic, algebra and word problems for the GAT quantitative section.',
                45, 'Mixed', 'Practice', ['mathematics' => 30]],
            ['nts-analytical-practice', 'NTS Analytical Reasoning Practice', 'Series, coding, arrangements and logical puzzles for the GAT analytical section.',
                45, 'Mixed', 'Practice', ['analytical-reasoning' => 30]],
        ],
        'spsc' => [
            ['spsc-cce-screening-mock', 'SPSC CCE Screening Mock (200 MCQs)', 'The newer 200-MCQ CCE screening format: English 25%, Pakistan affairs 20%, current affairs 20%, everyday science 15%, Islamiat and general ability 20%.',
                180, 'Mixed', 'Mock', ['english' => 50, 'pakistan-studies' => 40, 'current-affairs' => 40, 'everyday-science' => 30, 'islamiat' => 20, 'mathematics' => 10, 'analytical-reasoning' => 10]],
            ['spsc-screening-mock-100', 'SPSC Screening Mock (100 MCQs)', 'The 100-MCQ, 90-minute SPSC screening format in the same proportions.',
                90, 'Mixed', 'Mock', ['english' => 25, 'pakistan-studies' => 20, 'current-affairs' => 20, 'everyday-science' => 15, 'islamiat' => 10, 'mathematics' => 5, 'analytical-reasoning' => 5]],
            ['spsc-general-recruitment-mcqs', 'SPSC General Recruitment MCQs (50)', 'A short paper like SPSC tests for lecturer, assistant and other posts.',
                45, 'Mixed', 'Practice', ['english' => 10, 'general-knowledge' => 10, 'current-affairs' => 10, 'pakistan-studies' => 10, 'islamiat' => 5, 'everyday-science' => 5]],
            ['spsc-english-practice', 'SPSC English Practice', 'Grammar, vocabulary, synonyms, antonyms and sentence correction for SPSC papers.',
                30, 'Medium', 'Practice', ['english' => 30]],
        ],
    ];

    public function up(): void
    {
        $categories = Category::pluck('id', 'slug');

        foreach (self::EXAMS as $slug => [$name, $organization, $icon, $description, $tags, $applicants]) {
            $exam = Exam::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'organization' => $organization, 'description' => $description, 'icon' => $icon,
                'category_tags' => $tags, 'job_count' => 0, 'applicants' => $applicants, 'status' => 'Open',
            ]);

            foreach (self::TESTS[$slug] as [$testSlug, $title, $testDescription, $minutes, $difficulty, $kind, $mix]) {
                if (array_diff(array_keys($mix), $categories->keys()->all())) {
                    continue; // a category is missing on this database
                }
                $single = count($mix) === 1;
                PracticeTest::updateOrCreate(['slug' => $testSlug], [
                    'title' => $title, 'description' => $testDescription,
                    'category_id' => $categories[array_key_first($mix)],
                    // Stored as a list, not an object: MySQL JSON re-sorts object keys (see PracticeTest::sections()).
                    'category_mix' => $single ? null : array_map(fn ($c, $n) => ['category' => $c, 'count' => $n], array_keys($mix), $mix),
                    'question_count' => array_sum($mix), 'duration_minutes' => $minutes, 'difficulty' => $difficulty,
                    'kind' => $kind, 'exam_id' => $exam->id,
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::TESTS as $tests) {
            PracticeTest::whereIn('slug', array_column($tests, 0))->delete();
        }
        Exam::whereIn('slug', array_keys(self::EXAMS))->delete();
    }
};
