<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

/**
 * "MCQ Images": picks random approved MCQs and draws them as branded images in the browser
 * (canvas, so nothing depends on the server's image libraries), for posting in Facebook
 * groups that refuse links. The answer key comes as an image and as copyable text.
 */
class McqImageController extends Controller
{
    public const LAYOUTS = ['set' => 'All questions on one image (1080×1350)', 'single' => 'One question per image (1080×1080)'];

    public function index(Request $request)
    {
        $categories = Category::coreFirst(Category::withStats()->where('question_count', '>', 0)->values());
        $category = $categories->firstWhere('slug', $request->query('category')) ?? $categories->first();
        $count = max(1, min(10, (int) $request->query('count', 5)));
        $difficulty = in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard'], true) ? $request->query('difficulty') : null;
        $layout = array_key_exists((string) $request->query('layout'), self::LAYOUTS) ? $request->query('layout') : 'set';

        $questions = $category
            ? Question::approved()->where('category_id', $category->id)
                ->when($difficulty, fn ($q) => $q->where('difficulty', $difficulty))
                // Short enough to stay readable on a phone screen.
                ->whereRaw('CHAR_LENGTH(text) <= 180')
                ->whereRaw('GREATEST(CHAR_LENGTH(option_a), CHAR_LENGTH(option_b), CHAR_LENGTH(option_c), CHAR_LENGTH(option_d)) <= 60')
                ->inRandomOrder()->limit($count)->get()
            : collect();

        return view('admin.mcq-images', [
            'categories' => $categories,
            'category' => $category,
            'count' => $count,
            'difficulty' => $difficulty,
            'layout' => $layout,
            'questions' => $questions->map(fn (Question $q) => [
                'text' => $q->text,
                'options' => $q->options(),
                'answer' => $q->correct_answer,
                'explanation' => (string) $q->explanation,
            ])->values(),
        ]);
    }
}
