<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\TestResult;
use App\Services\StudyStats;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::withStats();
        $user = auth()->user();

        // Popular Categories: the core exam subjects first, then everything else alphabetically.
        $popularCategories = Category::coreFirst($categories);

        // Guests see an example dashboard card (same sample numbers as the original React app).
        $preview = $user
            ? StudyStats::userStats($user) + ['name' => $user->name, 'streak' => $user->currentStreak()]
            : ['name' => 'Ahmed Raza', 'questionsAttempted' => 1284, 'averageScore' => 76, 'accuracy' => 79, 'testsCompleted' => 38, 'streak' => 6];

        return view('public.home', [
            'categories' => $categories,
            'popularCategories' => $popularCategories,
            'exams' => Exam::withOpenJobs()->orderBy('name')->get(),
            'featuredTests' => PracticeTest::with('category')->orderByDesc('attempts')->take(6)->get(),
            'preview' => $preview,
            'latestResult' => $user ? TestResult::where('user_id', $user->id)->latest('taken_at')->first() : null,
            'totalQuestions' => $categories->sum('question_count'),
            'totalTests' => $categories->sum('test_count'),
        ]);
    }
}
