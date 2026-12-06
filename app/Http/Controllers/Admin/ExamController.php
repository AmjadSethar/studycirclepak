<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Support\Ui;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Exams (exam groups such as Government Jobs, Police Tests) shown on the public Jobs & Exams page. */
class ExamController extends Controller
{
    public function index()
    {
        return view('admin.exams', ['exams' => Exam::orderBy('name')->get()]);
    }

    private function validated(Request $request, ?Exam $exam = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', CategoryController::SLUG_RULE, Rule::unique('exams', 'slug')->ignore($exam?->id)],
            'organization' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'icon' => ['required', Rule::in(array_keys(Ui::ICONS))],
            'category_tags' => ['nullable', 'string', 'max:1000'],
            'job_count' => ['required', 'integer', 'min:0'],
            'applicants' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::in(['Open', 'Closed'])],
        ], ['slug.regex' => 'Slug must be lowercase, letters/numbers and hyphens only.', 'slug.unique' => 'That slug is already in use.']);

        $data['category_tags'] = array_values(array_filter(array_map('trim', explode(',', (string) ($data['category_tags'] ?? '')))));

        return $data;
    }

    public function store(Request $request)
    {
        $exam = Exam::create($this->validated($request));

        return back()->with('toast', ["\"{$exam->name}\" created.", 'success']);
    }

    public function update(Request $request, Exam $exam)
    {
        $exam->update($this->validated($request, $exam));

        return back()->with('toast', ["\"{$exam->name}\" updated.", 'success']);
    }

    public function destroy(Exam $exam)
    {
        $exam->delete(); // linked mock tests are kept (exam_id set null)

        return back()->with('toast', ["\"{$exam->name}\" deleted.", 'success']);
    }

    public function toggleStatus(Exam $exam)
    {
        $exam->update(['status' => $exam->status === 'Open' ? 'Closed' : 'Open']);
        $state = $exam->status === 'Closed' ? 'closed' : 'open';

        return back()->with('toast', ["Marked \"{$exam->name} Recruitment\" as {$state}.", 'success']);
    }
}
