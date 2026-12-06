<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionImporter;
use App\Support\Ui;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), Ui::STATUSES, true) ? $request->query('status') : 'All';
        $categorySlug = (string) $request->query('category', '');
        $search = trim((string) $request->query('q', ''));

        $questions = Question::with('category')
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($status !== 'All', fn ($q) => $q->where('status', $status))
            ->search($search)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.questions', [
            'questions' => $questions,
            'categories' => Category::with('subjects')->orderBy('name')->get(),
            'status' => $status,
            'categorySlug' => $categorySlug,
            'search' => $search,
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'option_a' => ['required', 'string', 'max:1000'],
            'option_b' => ['required', 'string', 'max:1000'],
            'option_c' => ['required', 'string', 'max:1000'],
            'option_d' => ['required', 'string', 'max:1000'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'subject' => ['required', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'source' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (now()->year + 1)],
            'tags' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(Ui::STATUSES)],
        ]);
        $data['topic'] = ($data['topic'] ?? '') ?: $data['subject'];
        $data['tags'] = array_values(array_filter(array_map('trim', explode(',', (string) ($data['tags'] ?? '')))));

        return $data;
    }

    public function store(Request $request)
    {
        Question::create($this->validated($request) + [
            'created_by_id' => $request->user()->id,
            'created_by_name' => $request->user()->name,
        ]);

        return back()->with('toast', ['Question added.', 'success']);
    }

    public function update(Request $request, Question $question)
    {
        $question->update($this->validated($request));

        return back()->with('toast', ['Question updated.', 'success']);
    }

    public function importForm()
    {
        return view('admin.questions-import', [
            'categories' => Category::with('subjects')->orderBy('name')->get(),
            'report' => session('importReport'),
        ]);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
            'status' => ['required', Rule::in(Ui::STATUSES)],
            'source' => ['nullable', 'string', 'max:255'],
            'dry_run' => ['nullable', 'boolean'],
        ], ['file.mimes' => 'Upload a .csv file. In Excel use File › Save As › CSV UTF-8.']);

        $dryRun = (bool) ($data['dry_run'] ?? false);
        $report = (new QuestionImporter(
            defaultStatus: $data['status'],
            defaultSource: ($data['source'] ?? '') ?: 'StudyCirclePak Team',
            createdById: $request->user()->id,
            createdByName: $request->user()->name,
            dryRun: $dryRun,
        ))->import($request->file('file')->getRealPath());
        $report['dry_run'] = $dryRun;
        $report['file'] = $request->file('file')->getClientOriginalName();

        $verb = $dryRun ? 'ready to import' : 'imported';
        $tone = $report['imported'] > 0 ? 'success' : 'error';

        return redirect()->route('admin.questions.import')
            ->with('importReport', $report)
            ->with('toast', ["{$report['imported']} question(s) {$verb}.", $tone]);
    }

    public function template()
    {
        return response(QuestionImporter::template(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="studycircle-mcq-template.csv"',
        ]);
    }

    /** Bulk (or single-row) approve / reject / delete. */
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['Approved', 'Rejected', 'delete'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], ['ids.required' => 'Select at least one question.']);

        $query = Question::whereIn('id', $data['ids']);
        $count = $query->count();
        if ($data['action'] === 'delete') {
            $query->delete();
            $message = $count === 1 ? 'Question deleted.' : "{$count} question(s) deleted.";
        } else {
            $query->update(['status' => $data['action']]);
            $message = $count === 1 ? "Question marked as {$data['action']}." : "{$count} question(s) marked as {$data['action']}.";
        }

        return back()->with('toast', [$message, 'success']);
    }
}
