<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

/**
 * "MCQ Images" and "MCQ Videos": pick random approved MCQs and draw them in the browser
 * (canvas, so nothing depends on the server's image or video tools). Images are for Facebook
 * groups that refuse links; videos are vertical clips for YouTube Shorts, Reels and TikTok.
 */
class McqImageController extends Controller
{
    public const LAYOUTS = ['set' => 'All questions on one image (1080×1350)', 'single' => 'One question per image (1080×1080)'];

    public function index(Request $request)
    {
        $layout = array_key_exists((string) $request->query('layout'), self::LAYOUTS) ? $request->query('layout') : 'set';

        return view('admin.mcq-images', $this->pick($request, 10, 5, 180, 60) + ['layout' => $layout]);
    }

    /** Short vertical MCQ videos (question, countdown, answer) for YouTube Shorts, Reels and TikTok. */
    public function videos(Request $request)
    {
        return view('admin.mcq-videos', $this->pick($request, 3, 1, 150, 45));
    }

    /** Random approved MCQs from the chosen subject, short enough to read on a phone. */
    private function pick(Request $request, int $max, int $default, int $maxText, int $maxOption): array
    {
        $categories = Category::coreFirst(Category::withStats()->where('question_count', '>', 0)->values());
        $category = $categories->firstWhere('slug', $request->query('category')) ?? $categories->first();
        $count = max(1, min($max, (int) $request->query('count', $default)));
        $difficulty = in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard'], true) ? $request->query('difficulty') : null;

        $questions = $category
            ? Question::approved()->where('category_id', $category->id)
                ->when($difficulty, fn ($q) => $q->where('difficulty', $difficulty))
                ->whereRaw('CHAR_LENGTH(text) <= ?', [$maxText])
                ->whereRaw('GREATEST(CHAR_LENGTH(option_a), CHAR_LENGTH(option_b), CHAR_LENGTH(option_c), CHAR_LENGTH(option_d)) <= ?', [$maxOption])
                ->inRandomOrder()->limit($count)->get()
            : collect();

        return [
            'categories' => $categories,
            'category' => $category,
            'count' => $count,
            'difficulty' => $difficulty,
            'questions' => $questions->map(fn (Question $q) => [
                'text' => $q->text,
                'options' => $q->options(),
                'answer' => $q->correct_answer,
                'explanation' => (string) $q->explanation,
            ])->values(),
        ];
    }
}
