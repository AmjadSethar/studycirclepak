<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Payment;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\QuestionSubmission;
use App\Models\TestResult;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('status', 'Active')->count(),
            'totalQuestions' => Question::count(),
            'pendingQuestions' => QuestionSubmission::where('status', 'Pending')->count(),
            'totalTests' => PracticeTest::count(),
            'completedTests' => TestResult::count(),
            'revenue' => (int) Payment::where('status', 'Paid')->sum('amount'),
            'memberships' => User::where('membership', 'Pro')->count(),
        ];

        // Cumulative registered users at the end of each of the last 6 months.
        $userGrowth = collect(ReportController::lastMonths(6))->map(fn ($m) => [
            'label' => $m['label'],
            'value' => User::where('joined_at', '<', $m['end'])->count(),
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'userGrowth' => $userGrowth,
            'categoryPopularity' => ReportController::categoryPopularity(),
            'activity' => ActivityLog::orderByDesc('timestamp')->take(15)->get(),
        ]);
    }
}
