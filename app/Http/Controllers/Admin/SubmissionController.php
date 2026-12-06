<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionSubmission;
use App\Support\Ui;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        return $this->listing($request, 'All', 'admin.submissions');
    }

    /** "Question Review" — the same list, defaulting to Pending. */
    public function review(Request $request)
    {
        return $this->listing($request, 'Pending', 'admin.review');
    }

    private function listing(Request $request, string $defaultStatus, string $routeName)
    {
        $status = $request->query('status', $defaultStatus);
        $status = in_array($status, Ui::STATUSES, true) ? $status : 'All';

        return view('admin.submissions', [
            'submissions' => QuestionSubmission::with('submittedBy')
                ->when($status !== 'All', fn ($q) => $q->where('status', $status))
                ->orderByDesc('submitted_at')
                ->get(),
            'status' => $status,
            'routeName' => $routeName,
            'pageTitle' => $routeName === 'admin.review' ? 'Question Review' : 'Member Submitted Questions',
        ]);
    }

    public function update(Request $request, QuestionSubmission $submission)
    {
        $status = $request->validate(['status' => ['required', Rule::in(Ui::STATUSES)]])['status'];

        // Validate up front so an approval can never leave the submission "Approved" with no Question created.
        $category = null;
        if ($status === 'Approved') {
            $category = Category::where('name', $submission->category)->first();
            if (! $category) {
                return back()->with('toast', ["No category named \"{$submission->category}\" exists.", 'error']);
            }
        }

        // A submission publishes at most ONE question (tracked by question_id):
        // approving again re-publishes it, any other status takes it offline with the same status.
        DB::transaction(function () use ($submission, $status, $category) {
            $submission->update(['status' => $status]);
            $published = $submission->publishedQuestion;

            if ($published) {
                $published->update(['status' => $status]);
            } elseif ($status === 'Approved') {
                $question = Question::create([
                    'text' => $submission->question,
                    'option_a' => $submission->option_a,
                    'option_b' => $submission->option_b,
                    'option_c' => $submission->option_c,
                    'option_d' => $submission->option_d,
                    'correct_answer' => $submission->correct_answer,
                    'explanation' => $submission->explanation,
                    'category_id' => $category->id,
                    'subject' => $submission->subject,
                    'topic' => $submission->subject,
                    'difficulty' => $submission->difficulty,
                    'source' => $submission->source,
                    'year' => $submission->year,
                    'tags' => [],
                    'status' => 'Approved',
                    'created_by_id' => $submission->submitted_by_id,
                    'created_by_name' => $submission->submittedBy?->name ?? 'StudyCirclePak Member',
                ]);
                $submission->update(['question_id' => $question->id]);
            }
        });

        return back()->with('toast', ["Submission marked as {$status}.", 'success']);
    }
}
