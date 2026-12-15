<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\TestResult;
use App\Services\StudyStats;

class HomeController extends Controller
{
    /** Exam groups shown under "Featured Practice Tests" on the home page, in this order. */
    public const FEATURED_EXAMS = ['css', 'fpsc', 'pms', 'nts', 'spsc', 'hat'];

    /** How many categories the homepage shows before the "View more" button. */
    public const HOME_CATEGORIES = 8;

    public function __invoke()
    {
        $categories = Category::withStats();
        $user = auth()->user();

        // Popular Categories: the first 8, core exam subjects first; "View more" links to the full list.
        $popularCategories = Category::coreFirst($categories)->take(self::HOME_CATEGORIES);

        // Guests see an example dashboard card (same sample numbers as the original React app).
        $preview = $user
            ? StudyStats::userStats($user) + ['name' => $user->name, 'streak' => $user->currentStreak()]
            : ['name' => 'Ahmed Raza', 'questionsAttempted' => 1284, 'averageScore' => 76, 'accuracy' => 79, 'testsCompleted' => 38, 'streak' => 6];

        return view('public.home', [
            'categories' => $categories,
            'popularCategories' => $popularCategories,
            // The featured commission exams have their own section, so they are not repeated here.
            'exams' => Exam::withOpenJobs()->whereNotIn('slug', self::FEATURED_EXAMS)->orderBy('name')->get(),
            // "Featured Practice Tests": one card per featured exam, listing its tests (mocks first).
            'featuredExams' => Exam::whereIn('slug', self::FEATURED_EXAMS)
                ->with(['tests' => fn ($q) => $q->orderByRaw("CASE WHEN kind = 'Mock' THEN 0 ELSE 1 END")->orderByDesc('question_count')->orderBy('id')])
                ->get()->sortBy(fn ($exam) => array_search($exam->slug, self::FEATURED_EXAMS, true))->values(),
            'preview' => $preview,
            'latestResult' => $user ? TestResult::where('user_id', $user->id)->latest('taken_at')->first() : null,
            'totalQuestions' => $categories->sum('question_count'),
            'totalTests' => $categories->sum('test_count'),
        ]);
    }
}
