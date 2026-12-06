<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Payment;
use App\Models\QuestionSubmission;
use App\Models\TestResult;
use App\Models\User;

class ReportController extends Controller
{
    /** [{label, start, end}] for the last $n calendar months, oldest first. */
    public static function lastMonths(int $n): array
    {
        $months = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $start = now()->startOfMonth()->subMonthsNoOverflow($i);
            $months[] = ['label' => $start->format('M'), 'start' => $start, 'end' => $start->copy()->addMonthNoOverflow()];
        }

        return $months;
    }

    /** Top 6 categories by approved question volume, as {subject, value (normalized %), count}. */
    public static function categoryPopularity(): array
    {
        $rows = Category::withCount(['approvedQuestions as question_count'])->orderByDesc('question_count')->orderBy('name')->take(6)->get();
        $max = max(1, (int) $rows->max('question_count'));

        return $rows->map(fn ($c) => [
            'subject' => $c->name,
            'count' => (int) $c->question_count,
            'value' => (int) round($c->question_count / $max * 100),
        ])->all();
    }

    private function data(): array
    {
        $months = self::lastMonths(6);
        $rangeStart = $months[0]['start'];
        $thisMonth = end($months)['start'];

        $results = TestResult::where('taken_at', '>=', $rangeStart)->pluck('taken_at');
        $payments = Payment::where('created_at', '>=', $rangeStart)->where('status', 'Paid')->get(['created_at', 'amount']);
        $reviewed = QuestionSubmission::whereIn('status', ['Approved', 'Rejected'])->count();
        $approved = QuestionSubmission::where('status', 'Approved')->count();

        return [
            'testsThisMonth' => TestResult::where('taken_at', '>=', $thisMonth)->count(),
            'newUsersThisMonth' => User::where('joined_at', '>=', $thisMonth)->count(),
            'avgScore' => (int) round((float) TestResult::avg('score')),
            'approvalRate' => $reviewed > 0 ? (int) round($approved / $reviewed * 100) : 0,
            'attemptsByMonth' => array_map(fn ($m) => [
                'label' => $m['label'],
                'value' => $results->filter(fn ($t) => $t >= $m['start'] && $t < $m['end'])->count(),
            ], $months),
            'revenueByMonth' => array_map(fn ($m) => [
                'label' => $m['label'],
                'value' => (int) $payments->filter(fn ($p) => $p->created_at >= $m['start'] && $p->created_at < $m['end'])->sum('amount'),
            ], $months),
            'categoryPopularity' => self::categoryPopularity(),
        ];
    }

    public function index()
    {
        return view('admin.reports', $this->data());
    }

    public function export()
    {
        $r = $this->data();
        $lines = ['section,label,value'];
        foreach ($r['attemptsByMonth'] as $row) {
            $lines[] = "test_attempts,{$row['label']},{$row['value']}";
        }
        foreach ($r['revenueByMonth'] as $row) {
            $lines[] = "revenue,{$row['label']},{$row['value']}";
        }
        foreach ($r['categoryPopularity'] as $row) {
            $lines[] = 'category_questions,"' . str_replace('"', '""', $row['subject']) . "\",{$row['count']}";
        }
        $lines[] = "summary,tests_this_month,{$r['testsThisMonth']}";
        $lines[] = "summary,new_users_this_month,{$r['newUsersThisMonth']}";
        $lines[] = "summary,avg_score,{$r['avgScore']}";
        $lines[] = "summary,approval_rate,{$r['approvalRate']}";

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="studycircle-report-' . now()->toDateString() . '.csv"',
        ]);
    }
}
