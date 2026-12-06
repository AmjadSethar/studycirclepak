<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Practice tests + mock tests ("Assessments"). */
class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $kind = in_array($request->query('kind'), ['Practice', 'Mock'], true) ? $request->query('kind') : 'All';

        return view('admin.assessments', [
            'tests' => PracticeTest::with('category')->when($kind !== 'All', fn ($q) => $q->where('kind', $kind))->orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
            'exams' => Exam::orderBy('name')->get(),
            'kind' => $kind,
        ]);
    }

    private function validated(Request $request, ?PracticeTest $test = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', CategoryController::SLUG_RULE, Rule::unique('practice_tests', 'slug')->ignore($test?->id)],
            'description' => ['required', 'string', 'max:2000'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'kind' => ['required', Rule::in(['Practice', 'Mock'])],
            'question_count' => ['required', 'integer', 'min:1', 'max:200'],
            'duration_minutes' => ['required', 'integer', 'min:0', 'max:600'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard', 'Mixed'])],
            'exam_id' => ['nullable', 'integer', Rule::exists('exams', 'id')],
        ], ['slug.regex' => 'Slug must be lowercase, letters/numbers and hyphens only.', 'slug.unique' => 'That slug is already in use.']);
    }

    public function store(Request $request)
    {
        $test = PracticeTest::create($this->validated($request));

        return back()->with('toast', ["\"{$test->title}\" created.", 'success']);
    }

    public function update(Request $request, PracticeTest $test)
    {
        $test->update($this->validated($request, $test));

        return back()->with('toast', ["\"{$test->title}\" updated.", 'success']);
    }

    public function destroy(PracticeTest $test)
    {
        $test->delete(); // past results keep their title snapshot (test_id set null)

        return back()->with('toast', ["\"{$test->title}\" removed.", 'success']);
    }
}
