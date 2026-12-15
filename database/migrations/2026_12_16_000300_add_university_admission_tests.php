<?php

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use Illuminate\Database\Migrations\Migration;

/**
 * Splits university admission tests into one exam group per university, each with BS and MS tests:
 *  - GIKI: BS Engineering/Computing exam on Mathematics, Physics and English (widely reported as 30/30/20 MCQs in
 *    120 minutes), a Management Sciences exam, and the GIKI General Admission Test for MS (GIKI calls it a
 *    GRE General type test; a GRE or HAT score is accepted instead).
 *  - NUST NET: 200 MCQs in 3 hours; Engineering Mathematics 80, Physics 60, Chemistry 30, English 20, Intelligence 10
 *    (Computing swaps Chemistry for Computer Science). MS admission takes GAT-General/HAT or NUST's own GNET.
 *  - FAST-NU: weights from nu.edu.pk/Admissions/TestPattern. BS (CS/Engg.) Adv. Math 50%, Basic Math 20%,
 *    Analytical & IQ 20%, English 10%; BBA/BS business Basic Math 50%, Analytical 25%, English 10%, Essay 15%;
 *    MS (Computing) Analytical 30%, Quantitative 30%, Specialization 30%, Essay 10%. Essays are not simulated.
 *  - UET ECAT (ecat.uet.edu.pk): 100 MCQs in 100 minutes, 10 English and 30 each in the three chosen subjects,
 *    4 marks each, no negative marking.
 * The existing combined "University Entry Tests" group stays for NTS NAT and other universities.
 * Re-run at the end of DatabaseSeeder (needs the categories).
 */
return new class extends Migration
{
    /** [slug, name, organization, description, icon, category tags] */
    private const EXAMS = [
        ['giki', 'GIKI Admission Test', 'Ghulam Ishaq Khan Institute (GIKI), Topi',
            'GIKI admission test practice for BS Engineering, Computing and Management Sciences (Mathematics, Physics and English) and for MS (the GIKI General Admission Test, verbal and quantitative in the GRE style).',
            'GraduationCap', ['Mathematics', 'Physics', 'English', 'Analytical Reasoning']],
        ['nust-net', 'NUST Entry Test (NET)', 'National University of Sciences & Technology (NUST)',
            'NUST NET practice: 200 MCQs in 3 hours for Engineering (Mathematics, Physics, Chemistry, English, Intelligence) and Computing (Computer Science in place of Chemistry), plus MS admission practice in the GAT/HAT pattern.',
            'GraduationCap', ['Mathematics', 'Physics', 'Chemistry', 'Computer Science', 'English']],
        ['fast-nu', 'FAST-NU Admission Test', 'FAST National University of Computer & Emerging Sciences',
            'FAST-NU admission test practice using the official section weights for BS Computing and Engineering, BBA and BS business programmes, and MS Computing. The real test has negative marking and no calculators.',
            'Cpu', ['Mathematics', 'Analytical Reasoning', 'English', 'Computer Science']],
        ['uet-ecat', 'UET ECAT (Engineering College Admission Test)', 'UET Lahore: ECAT',
            'UET ECAT practice: 100 MCQs in 100 minutes, 10 English and 30 each in Mathematics, Physics and Chemistry or Computer Science. Each correct answer is worth 4 marks with no negative marking. Includes MS entry test practice.',
            'Wrench', ['Mathematics', 'Physics', 'Chemistry', 'Computer Science', 'English']],
    ];

    /** [exam slug, test slug, title, description, minutes, kind, [category slug => count, ...]] */
    private const TESTS = [
        // GIKI
        ['giki', 'giki-bs-engineering-computing-mock', 'GIKI BS Engineering & Computing Full Mock', '80 MCQs in 120 minutes: Mathematics 30, Physics 30 and English 20, the GIKI Engineering/Computing exam for Engineering, CS, AI, Cyber Security, Software Engineering and Data Science.',
            120, 'Mock', ['mathematics' => 30, 'physics' => 30, 'english' => 20]],
        ['giki', 'giki-bs-management-sciences-mock', 'GIKI BS Management Sciences Mock', '80 MCQs in 120 minutes on mathematics, English and analytical reasoning for the GIKI Management exam (BS Management Sciences).',
            120, 'Mock', ['mathematics' => 30, 'english' => 25, 'analytical-reasoning' => 25]],
        ['giki', 'giki-mathematics-practice', 'GIKI Mathematics Practice (FSc Level)', 'Algebra, functions, trigonometry, calculus, vectors and analytical geometry at FSc level for the GIKI BS test.',
            45, 'Practice', ['mathematics' => 30]],
        ['giki', 'giki-physics-practice', 'GIKI Physics Practice (FSc Level)', 'Mechanics, waves, electricity, magnetism and modern physics at FSc level for the GIKI BS test.',
            45, 'Practice', ['physics' => 30]],
        ['giki', 'giki-english-practice', 'GIKI English Practice', 'Vocabulary, grammar, sentence correction and comprehension for the English section of the GIKI BS test.',
            30, 'Practice', ['english' => 20]],
        ['giki', 'giki-ms-general-admission-test-mock', 'GIKI MS General Admission Test Mock', '80 MCQs in 120 minutes of verbal, quantitative and analytical reasoning in the GRE General style that GIKI uses for MS and PhD admission.',
            120, 'Mock', ['english' => 20, 'verbal-reasoning' => 15, 'mathematics' => 30, 'analytical-reasoning' => 15]],

        // NUST NET
        ['nust-net', 'nust-net-engineering-full-mock', 'NUST NET Engineering Full Mock', '200 MCQs in 3 hours as in NET Engineering: Mathematics 80, Physics 60, Chemistry 30, English 20 and Intelligence 10.',
            180, 'Mock', ['mathematics' => 80, 'physics' => 60, 'chemistry' => 30, 'english' => 20, 'analytical-reasoning' => 10]],
        ['nust-net', 'nust-net-computing-full-mock', 'NUST NET Computing Full Mock', '200 MCQs in 3 hours as in NET Computing (ICS students): Mathematics 80, Physics 60, Computer Science 30, English 20 and Intelligence 10.',
            180, 'Mock', ['mathematics' => 80, 'physics' => 60, 'computer-science' => 30, 'english' => 20, 'analytical-reasoning' => 10]],
        ['nust-net', 'nust-net-engineering-half-mock', 'NUST NET Engineering Half-Length Mock', '100 MCQs in 90 minutes in the same proportions as the full NET Engineering paper, for a shorter timed sitting.',
            90, 'Mock', ['mathematics' => 40, 'physics' => 30, 'chemistry' => 15, 'english' => 10, 'analytical-reasoning' => 5]],
        ['nust-net', 'nust-net-mathematics-practice', 'NUST NET Mathematics Practice', 'FSc mathematics at NET level: functions, calculus, matrices, sequences, trigonometry and analytical geometry.',
            50, 'Practice', ['mathematics' => 40]],
        ['nust-net', 'nust-net-physics-chemistry-practice', 'NUST NET Physics & Chemistry Practice', 'FSc physics and chemistry MCQs at NET level, with explanations after every answer.',
            50, 'Practice', ['physics' => 20, 'chemistry' => 20]],
        ['nust-net', 'nust-ms-admission-test-mock', 'NUST MS Admission Test Mock (GAT / HAT Pattern)', '100 MCQs in 120 minutes of verbal, analytical and quantitative reasoning in the GAT-General / HAT pattern that NUST accepts for MS admission.',
            120, 'Mock', ['english' => 15, 'verbal-reasoning' => 15, 'analytical-reasoning' => 30, 'mathematics' => 40]],

        // FAST-NU
        ['fast-nu', 'fast-bs-computing-engineering-mock', 'FAST BS Computing & Engineering Mock', '100 MCQs in 120 minutes with the official weights: Advanced and Basic Mathematics 70%, Analytical Skills & IQ 20%, English 10%.',
            120, 'Mock', ['mathematics' => 70, 'analytical-reasoning' => 20, 'english' => 10]],
        ['fast-nu', 'fast-bba-business-mock', 'FAST BBA & BS Business Mock', '85 MCQs in 100 minutes with the official weights for BBA, BS Accounting & Finance, Business Analytics and FinTech: Basic Math 50, Analytical & IQ 25, English 10. The 15% essay is not included.',
            100, 'Mock', ['mathematics' => 50, 'analytical-reasoning' => 25, 'english' => 10]],
        ['fast-nu', 'fast-ms-computing-mock', 'FAST MS Computing Admission Mock', '90 MCQs in 120 minutes with the official MS (Computing) weights: Analytical Skills & IQ 30, Quantitative Methods 30, Specialization (Computer Science) 30. The 10% essay is not included.',
            120, 'Mock', ['analytical-reasoning' => 30, 'mathematics' => 30, 'computer-science' => 30]],
        ['fast-nu', 'fast-mathematics-practice', 'FAST Advanced Mathematics Practice', 'Advanced and basic mathematics for the largest section of the FAST BS test. Practise without a calculator, as in the real test.',
            45, 'Practice', ['mathematics' => 30]],
        ['fast-nu', 'fast-analytical-iq-practice', 'FAST Analytical Skills & IQ Practice', 'Series, puzzles, logical deductions and critical reasoning for the Analytical Skills & IQ section.',
            40, 'Practice', ['analytical-reasoning' => 30]],

        // UET ECAT
        ['uet-ecat', 'uet-ecat-pre-engineering-mock', 'UET ECAT Full Mock (Maths, Physics, Chemistry)', '100 MCQs in 100 minutes: English 10, Mathematics 30, Physics 30 and Chemistry 30, for FSc Pre-Engineering students.',
            100, 'Mock', ['english' => 10, 'mathematics' => 30, 'physics' => 30, 'chemistry' => 30]],
        ['uet-ecat', 'uet-ecat-computer-science-mock', 'UET ECAT Full Mock (Maths, Physics, Computer Science)', '100 MCQs in 100 minutes: English 10, Mathematics 30, Physics 30 and Computer Science 30, for ICS students.',
            100, 'Mock', ['english' => 10, 'mathematics' => 30, 'physics' => 30, 'computer-science' => 30]],
        ['uet-ecat', 'uet-ecat-maths-statistics-cs-mock', 'UET ECAT Full Mock (Maths, Statistics, Computer Science)', '100 MCQs in 100 minutes: English 10, Mathematics 30, Statistics 30 and Computer Science 30.',
            100, 'Mock', ['english' => 10, 'mathematics' => 30, 'statistics' => 30, 'computer-science' => 30]],
        ['uet-ecat', 'uet-ecat-physics-practice', 'UET ECAT Physics Practice', 'Intermediate-level physics MCQs for the ECAT physics section.',
            30, 'Practice', ['physics' => 30]],
        ['uet-ecat', 'uet-ecat-chemistry-practice', 'UET ECAT Chemistry Practice', 'Intermediate-level chemistry MCQs for the ECAT chemistry section.',
            30, 'Practice', ['chemistry' => 30]],
        ['uet-ecat', 'uet-ms-entry-test-mock', 'UET MS Entry Test Mock (GAT / HAT Pattern)', '100 MCQs in 120 minutes of verbal, analytical and quantitative reasoning in the GAT-General / HAT-I pattern used for MS engineering admission.',
            120, 'Mock', ['english' => 15, 'verbal-reasoning' => 15, 'analytical-reasoning' => 30, 'mathematics' => 40]],
    ];

    public function up(): void
    {
        $categories = Category::pluck('id', 'slug');
        if ($categories->isEmpty()) {
            return; // fresh install before seeding
        }

        $exams = [];
        foreach (self::EXAMS as [$slug, $name, $organization, $description, $icon, $tags]) {
            $exams[$slug] = Exam::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'organization' => $organization, 'description' => $description,
                'icon' => $icon, 'category_tags' => $tags,
                'job_count' => 0, 'applicants' => 'BS & MS applicants', 'status' => 'Open',
            ]);
        }

        foreach (self::TESTS as [$exam, $slug, $title, $description, $minutes, $kind, $mix]) {
            if (array_diff(array_keys($mix), $categories->keys()->all())) {
                continue; // a category is missing on this database
            }
            $single = count($mix) === 1;
            PracticeTest::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'description' => $description,
                'category_id' => $categories[array_key_first($mix)],
                // Stored as a list, not an object: MySQL JSON re-sorts object keys (see PracticeTest::sections()).
                'category_mix' => $single ? null : array_map(fn ($c, $n) => ['category' => $c, 'count' => $n], array_keys($mix), $mix),
                'question_count' => array_sum($mix), 'duration_minutes' => $minutes, 'difficulty' => 'Mixed',
                'kind' => $kind, 'exam_id' => $exams[$exam]->id,
            ]);
        }

        Exam::where('slug', 'university-entry-tests')->update([
            'organization' => 'NTS NAT & other universities',
            'description' => 'Undergraduate admission practice for universities that use the NTS NAT or their own general entry test. GIKI, NUST, FAST and UET each have their own page with tests in their pattern.',
        ]);
    }

    public function down(): void
    {
        PracticeTest::whereIn('slug', array_column(self::TESTS, 1))->delete();
        Exam::whereIn('slug', array_column(self::EXAMS, 0))->delete();
    }
};
