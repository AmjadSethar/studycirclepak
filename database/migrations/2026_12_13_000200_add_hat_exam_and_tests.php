<?php

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds the HEC Aptitude Test (HAT), run by HEC's Educational Testing Council for MS/MPhil and PhD admission, as an
 * exam group with one full-length mock per HAT category and three section practice tests.
 * Pattern from HEC's "Approved Content Weightages for HEC HAT Regular Streams": 100 MCQs in 120 minutes, split
 * between English/Verbal, Analytical and Quantitative reasoning (V/A/Q):
 *  - HAT-I   (engineering, CS, maths, statistics, physics)               30 / 30 / 40
 *  - HAT-II  (management sciences, business)                              30 / 40 / 30
 *  - HAT-III (arts & humanities, social sciences, psychology, law)        40 / 35 / 25
 *  - HAT-IV  (agriculture, veterinary, biological, medical, physical sc.) 40 / 30 / 30
 *  - HAT-General (religious studies)                                      40 / 30 / 30
 * The verbal share is split evenly between the English and Verbal Reasoning banks.
 * Re-run at the end of DatabaseSeeder (needs the categories).
 */
return new class extends Migration
{
    /** [test slug, title, description, minutes, difficulty, kind, [category slug => count, ...]] */
    private const TESTS = [
        ['hat-i-full-length-mock', 'HAT-I Full-Length Mock — Engineering, CS & Physical Maths', '100 MCQs in 120 minutes in the HAT-I pattern: English/Verbal 30%, Analytical 30%, Quantitative 40%.',
            120, 'Mixed', 'Mock', ['english' => 15, 'verbal-reasoning' => 15, 'analytical-reasoning' => 30, 'mathematics' => 40]],
        ['hat-ii-full-length-mock', 'HAT-II Full-Length Mock — Management Sciences & Business', '100 MCQs in 120 minutes in the HAT-II pattern: English/Verbal 30%, Analytical 40%, Quantitative 30%.',
            120, 'Mixed', 'Mock', ['english' => 15, 'verbal-reasoning' => 15, 'analytical-reasoning' => 40, 'mathematics' => 30]],
        ['hat-iii-full-length-mock', 'HAT-III Full-Length Mock — Arts, Social Sciences & Law', '100 MCQs in 120 minutes in the HAT-III pattern: English/Verbal 40%, Analytical 35%, Quantitative 25%.',
            120, 'Mixed', 'Mock', ['english' => 20, 'verbal-reasoning' => 20, 'analytical-reasoning' => 35, 'mathematics' => 25]],
        ['hat-iv-full-length-mock', 'HAT-IV / HAT-General Full-Length Mock — Sciences & Religious Studies', '100 MCQs in 120 minutes in the HAT-IV and HAT-General pattern: English/Verbal 40%, Analytical 30%, Quantitative 30%.',
            120, 'Mixed', 'Mock', ['english' => 20, 'verbal-reasoning' => 20, 'analytical-reasoning' => 30, 'mathematics' => 30]],
        ['hat-verbal-reasoning-practice', 'HAT English & Verbal Reasoning Practice', 'Synonyms, antonyms, analogies, sentence completion, error spotting and comprehension for the HAT verbal section.',
            40, 'Mixed', 'Practice', ['english' => 15, 'verbal-reasoning' => 15]],
        ['hat-analytical-reasoning-practice', 'HAT Analytical Reasoning Practice', 'Seating and ordering puzzles, grouping, syllogisms, series and critical reasoning for the HAT analytical section.',
            40, 'Mixed', 'Practice', ['analytical-reasoning' => 30]],
        ['hat-quantitative-reasoning-practice', 'HAT Quantitative Reasoning Practice', 'Percentages, ratios, averages, speed and work, algebra, geometry and data interpretation for the HAT quantitative section.',
            40, 'Mixed', 'Practice', ['mathematics' => 30]],
    ];

    public function up(): void
    {
        $categories = Category::pluck('id', 'slug');
        if ($categories->isEmpty()) {
            return; // fresh install before seeding
        }

        $exam = Exam::updateOrCreate(['slug' => 'hat'], [
            'name' => 'HAT (HEC Aptitude Test)', 'organization' => 'HEC — Educational Testing Council (ETC)',
            'description' => 'The HEC Aptitude Test for MS/MPhil and PhD admission: 100 MCQs in 120 minutes on English/verbal, analytical and quantitative reasoning, weighted by HAT category (HAT-I to HAT-IV and HAT-General).',
            'icon' => 'GraduationCap', 'category_tags' => ['English', 'Verbal Reasoning', 'Analytical Reasoning', 'Mathematics'],
            'job_count' => 0, 'applicants' => 'MS/MPhil & PhD applicants', 'status' => 'Open',
        ]);

        foreach (self::TESTS as [$slug, $title, $description, $minutes, $difficulty, $kind, $mix]) {
            if (array_diff(array_keys($mix), $categories->keys()->all())) {
                continue; // a category is missing on this database
            }
            $single = count($mix) === 1;
            PracticeTest::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'description' => $description,
                'category_id' => $categories[array_key_first($mix)],
                // Stored as a list, not an object: MySQL JSON re-sorts object keys (see PracticeTest::sections()).
                'category_mix' => $single ? null : array_map(fn ($c, $n) => ['category' => $c, 'count' => $n], array_keys($mix), $mix),
                'question_count' => array_sum($mix), 'duration_minutes' => $minutes, 'difficulty' => $difficulty,
                'kind' => $kind, 'exam_id' => $exam->id,
            ]);
        }
    }

    public function down(): void
    {
        PracticeTest::whereIn('slug', array_column(self::TESTS, 0))->delete();
        Exam::where('slug', 'hat')->delete();
    }
};
