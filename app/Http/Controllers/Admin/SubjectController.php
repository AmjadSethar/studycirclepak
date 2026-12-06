<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $categorySlug = (string) $request->query('category', '');
        $subjects = Subject::with('category')
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->orderBy('name')
            ->get();

        return view('admin.subjects', [
            'subjects' => $subjects,
            'categories' => Category::orderBy('name')->get(),
            'categorySlug' => $categorySlug,
        ]);
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        $categoryId = (int) $request->input('category_id');

        return $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255',
                Rule::unique('subjects', 'name')->where('category_id', $categoryId)->ignore($subject?->id)],
            'slug' => ['required', 'string', 'max:191', CategoryController::SLUG_RULE,
                Rule::unique('subjects', 'slug')->where('category_id', $categoryId)->ignore($subject?->id)],
        ], [
            'slug.regex' => 'Slug must be lowercase, letters/numbers and hyphens only.',
            'slug.unique' => 'Another topic in this category already uses that slug.',
            'name.unique' => 'This category already has a topic with that name.',
        ]);
    }

    public function store(Request $request)
    {
        $subject = Subject::create($this->validated($request));

        return back()->with('toast', ["\"{$subject->name}\" created.", 'success']);
    }

    /** Questions link to their topic by (category_id, subject name), so a rename or move carries the questions along. */
    public function update(Request $request, Subject $subject)
    {
        $data = $this->validated($request, $subject);
        $moved = 0;

        DB::transaction(function () use ($subject, $data, &$moved) {
            $oldCategory = $subject->category_id;
            $oldName = $subject->name;
            $subject->update($data);

            if ($oldName !== $subject->name || $oldCategory !== $subject->category_id) {
                $questions = Question::where('category_id', $oldCategory)->where('subject', $oldName);
                // Keep a custom "topic" label; only follow it when it mirrored the subject name.
                (clone $questions)->where('topic', $oldName)->update(['topic' => $subject->name]);
                $moved = $questions->update(['subject' => $subject->name, 'category_id' => $subject->category_id]);
            }
        });

        $suffix = $moved ? " {$moved} question(s) moved with it." : '';

        return back()->with('toast', ["\"{$subject->name}\" updated.{$suffix}", 'success']);
    }

    public function destroy(Subject $subject)
    {
        $count = Question::where('category_id', $subject->category_id)->where('subject', $subject->name)->count();
        if ($count > 0) {
            return back()->with('toast', ["Can't remove \"{$subject->name}\" — it still has {$count} question(s). Move or delete them first.", 'error']);
        }
        $subject->delete();

        return back()->with('toast', ["\"{$subject->name}\" removed.", 'success']);
    }
}
