<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Ui;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public const SLUG_RULE = 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/';

    public function index()
    {
        return view('admin.categories', ['categories' => Category::withStats()]);
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', self::SLUG_RULE, Rule::unique('categories', 'slug')->ignore($category?->id)],
            'description' => ['required', 'string', 'max:2000'],
            'icon' => ['required', Rule::in(array_keys(Ui::ICONS))],
            'color' => ['required', Rule::in(Ui::COLORS)],
        ], ['slug.regex' => 'Slug must be lowercase, letters/numbers and hyphens only.', 'slug.unique' => 'That slug is already in use.']);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return back()->with('toast', ["\"{$category->name}\" created.", 'success']);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return back()->with('toast', ["\"{$category->name}\" updated.", 'success']);
    }

    public function destroy(Category $category)
    {
        $questions = $category->questions()->count();
        $tests = $category->tests()->count();
        if ($questions > 0 || $tests > 0) {
            return back()->with('toast', ["Can't delete this category — it still has {$questions} question(s) and {$tests} test(s). Move or delete those first.", 'error']);
        }
        $category->delete();

        return back()->with('toast', ["\"{$category->name}\" deleted.", 'success']);
    }
}
