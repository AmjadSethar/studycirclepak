<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\QuestionSubmission;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubmissionController extends Controller
{
    public function create()
    {
        return view('submit.create', [
            'categories' => Category::with('subjects')->orderBy('name')->get(),
            'submissionsOpen' => SiteSetting::current()->allow_submissions,
        ]);
    }

    public function store(Request $request)
    {
        if (! SiteSetting::current()->allow_submissions) {
            return back()->withInput()->withErrors(['question' => 'Question submissions are temporarily disabled.']);
        }

        $data = $request->validate([
            'question' => ['required', 'string', 'max:5000'],
            'option_a' => ['required', 'string', 'max:1000'],
            'option_b' => ['required', 'string', 'max:1000'],
            'option_c' => ['required', 'string', 'max:1000'],
            'option_d' => ['required', 'string', 'max:1000'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'subject' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'source' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . now()->year],
        ], ['category_id.required' => 'Please select a category.']);

        $category = Category::findOrFail($data['category_id']);
        QuestionSubmission::create([
            'question' => trim($data['question']),
            'option_a' => $data['option_a'],
            'option_b' => $data['option_b'],
            'option_c' => $data['option_c'],
            'option_d' => $data['option_d'],
            'correct_answer' => $data['correct_answer'],
            'explanation' => trim($data['explanation']),
            'category' => $category->name,
            'subject' => $data['subject'] ?: $category->name,
            'difficulty' => $data['difficulty'],
            'source' => $data['source'],
            'year' => $data['year'],
            'status' => 'Pending',
            'submitted_by_id' => $request->user()->id,
            'submitted_at' => now(),
        ]);
        ActivityLog::record('submission', "{$request->user()->name} submitted a new question in {$category->name}.", $request->user()->id);

        return redirect()->route('submit-question')->with('submitted', true)->with('toast', ['Question submitted for review!', 'success']);
    }
}
