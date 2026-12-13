<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Models\Category;
use App\Models\Exam;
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

    /**
     * Random approved MCQs, short enough to read on a phone. Either from one subject, or from an
     * exam's tagged questions ("exam-hat", "exam-gre", ...), optionally narrowed to one subject.
     */
    private function pick(Request $request, int $max, int $default, int $maxText, int $maxOption): array
    {
        $categories = Category::coreFirst(Category::withStats()->where('question_count', '>', 0)->values());
        $tagged = fn ($slug) => fn ($q) => $q->where('tags', 'like', '%"exam-'.$slug.'"%');
        // Tagged-question count per exam, all in one query.
        $counts = (array) Question::approved()->selectRaw(collect(DashboardController::EXAM_GROUPS)
            ->map(fn ($slug, $i) => "SUM(tags LIKE ?) AS c$i")->implode(', '),
            array_map(fn ($slug) => '%"exam-'.$slug.'"%', DashboardController::EXAM_GROUPS))->toBase()->first();
        $exams = Exam::whereIn('slug', DashboardController::EXAM_GROUPS)->get()
            ->each(fn ($e) => $e->tagged_count = (int) ($counts['c'.array_search($e->slug, DashboardController::EXAM_GROUPS, true)] ?? 0))
            ->filter(fn ($e) => $e->tagged_count > 0)
            ->sortBy(fn ($e) => array_search($e->slug, DashboardController::EXAM_GROUPS, true))->values();

        $exam = $exams->firstWhere('slug', $request->query('exam'));
        $category = $categories->firstWhere('slug', $request->query('category'));
        if (! $exam && ! $category) {
            $category = $categories->first();
        }
        $count = max(1, min($max, (int) $request->query('count', $default)));
        $difficulty = in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard'], true) ? $request->query('difficulty') : null;

        $questions = Question::approved()
            ->when($exam, fn ($q) => $q->where($tagged($exam->slug)))
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($difficulty, fn ($q) => $q->where('difficulty', $difficulty))
            ->whereRaw('CHAR_LENGTH(text) <= ?', [$maxText])
            ->whereRaw('GREATEST(CHAR_LENGTH(option_a), CHAR_LENGTH(option_b), CHAR_LENGTH(option_c), CHAR_LENGTH(option_d)) <= ?', [$maxOption])
            ->inRandomOrder()->limit($count)->get();

        return [
            'categories' => $categories,
            'category' => $category,
            'exams' => $exams,
            'exam' => $exam,
            // Shown on the images and videos: "HAT", "GRE Mathematics", "General Knowledge".
            'label' => trim(($exam ? $exam->shortName() : '').' '.($category ? $category->name : '')),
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
