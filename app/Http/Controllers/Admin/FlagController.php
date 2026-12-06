<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** "Reported Questions" — visitor reports from the Report button. Admins and moderators. */
class FlagController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), QuestionReport::STATUSES, true) ? $request->query('status') : 'Open';

        return view('admin.flags', [
            'reports' => QuestionReport::with(['question.category', 'user'])
                ->where('status', $status)
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
            'openCount' => QuestionReport::where('status', 'Open')->count(),
        ]);
    }

    public function update(Request $request, QuestionReport $report)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(QuestionReport::STATUSES)],
            'unpublish' => ['nullable', 'boolean'],
        ]);

        $report->update(['status' => $data['status']]);
        $message = "Report marked as {$data['status']}.";

        // Optionally take the question offline (back to "Needs Revision") and close its other open reports.
        if ($request->boolean('unpublish') && $report->question) {
            $report->question->update(['status' => 'Needs Revision']);
            QuestionReport::where('question_id', $report->question_id)->where('status', 'Open')->update(['status' => $data['status']]);
            $message = 'Question unpublished (Needs Revision) and its reports closed.';
        }

        return back()->with('toast', [$message, 'success']);
    }
}
