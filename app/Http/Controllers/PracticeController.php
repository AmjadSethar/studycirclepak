<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PracticeTest;
use App\Models\TestResult;
use App\Services\StudyStats;
use App\Support\Sitting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PracticeController extends Controller
{
    /** Question counts offered for practising before a test. */
    public const TEST_PRACTICE_SIZES = [10, 25, 50];

    public function setup(Request $request)
    {
        return view('mcq.setup', [
            'categories' => Category::with('subjects')->orderBy('name')->get(),
            'categorySlug' => (string) $request->query('category', ''),
            'subject' => (string) $request->query('subject', ''),
        ]);
    }

    /** Instant-feedback practice session. Config arrives as query params (?category=&subject=&difficulty=&count=&time=). */
    public function session(Request $request)
    {
        $category = $request->filled('category') ? Category::where('slug', $request->query('category'))->first() : null;
        $subject = $request->filled('subject') ? (string) $request->query('subject') : null;
        $difficulty = in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard', 'Mixed'], true) ? $request->query('difficulty') : 'Mixed';
        $count = max(1, min(200, (int) $request->query('count', 10)));
        $timeLimit = max(0, min(180, (int) $request->query('time', 0)));

        $questions = StudyStats::pickQuestions($category?->slug, $subject, $difficulty, $count);
        $title = $category ? "{$category->name} Practice Session" : ($subject ? "{$subject} Practice Session" : 'Custom Practice Session');

        return view('mcq.session', [
            'questions' => $questions->map->toClientArray(true)->values(),
            'heading' => $category?->name ?? ($subject ?: 'Mixed Practice'),
            'title' => $title,
            'sittingToken' => Sitting::start($questions->pluck('id')->all(), null, $title, 'practice'),
            'timeLimitMinutes' => $timeLimit,
            'exitUrl' => $this->exitUrl($request, route('practice', array_filter(['category' => $category?->slug, 'subject' => $subject]))),
        ]);
    }

    /** Where "Exit" goes: the page the user came from on this site, else the given fallback. */
    private function exitUrl(Request $request, string $fallback): string
    {
        $previous = (string) $request->headers->get('referer', '');
        $sameSite = $previous !== '' && parse_url($previous, PHP_URL_HOST) === $request->getHost();
        $isSession = str_contains((string) parse_url($previous, PHP_URL_PATH), '/practice/session');

        return $sameSite && ! $isSession ? $previous : $fallback;
    }

    public function testDetail(string $slug)
    {
        return view('mcq.test-detail', ['test' => PracticeTest::with('category')->where('slug', $slug)->firstOrFail()]);
    }

    /** Untimed warm-up for a test: questions drawn the same way as the test, with instant answers and explanations. */
    public function practiceTest(Request $request, string $slug)
    {
        $test = PracticeTest::with('category')->where('slug', $slug)->firstOrFail();
        $count = in_array((int) $request->query('count'), self::TEST_PRACTICE_SIZES, true) ? (int) $request->query('count') : 25;
        $questions = $test->drawQuestions()->shuffle()->take(min($count, $test->question_count))->values();
        $title = "{$test->title} — Practice";

        return view('mcq.session', [
            'questions' => $questions->map->toClientArray(true)->values(),
            'heading' => $test->title,
            'title' => $title,
            // No test id: a warm-up is practice, so it does not count as a test attempt.
            'sittingToken' => Sitting::start($questions->pluck('id')->all(), null, $title, 'practice'),
            'timeLimitMinutes' => 0,
            'exitUrl' => route('tests.show', $test->slug),
        ]);
    }

    /** Timed test — answers and explanations are NOT sent to the browser; scoring happens on submit. */
    public function take(string $slug)
    {
        $test = PracticeTest::with('category')->where('slug', $slug)->firstOrFail();
        $questions = $test->drawQuestions();

        return view('mcq.take', [
            'test' => $test,
            'questions' => $questions->map->toClientArray(false)->values(),
            'sittingToken' => Sitting::start($questions->pluck('id')->all(), $test->id, $test->title, 'test'),
        ]);
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'sittingToken' => ['required', 'string', 'max:64'],
            'answers' => ['nullable', 'array', 'max:200'],
            'answers.*' => ['nullable', Rule::in(['A', 'B', 'C', 'D'])],
        ]);

        // Only the questions this server handed out for this sitting are scored, and only once.
        $sitting = Sitting::pull($data['sittingToken']);
        if (! $sitting) {
            return response()->json(['message' => 'This session has expired or was already submitted. Please start a new one.'], 410);
        }

        $test = $sitting['test_id'] ? PracticeTest::find($sitting['test_id']) : null;
        $seconds = min(86400, time() - $sitting['at']); // server clock, not the browser's
        // Leaderboard/XP: timed tests only (practice reveals answers), and only at a humanly possible pace.
        $ranked = $sitting['mode'] === 'test' && $seconds >= count($sitting['ids']) * Sitting::MIN_SECONDS_PER_QUESTION;

        $result = StudyStats::submit(
            $request->user(),
            $test,
            $test?->title ?? $sitting['title'],
            $sitting['ids'],
            $data['answers'] ?? [],
            $seconds,
            $ranked,
        );

        return response()->json(['id' => $result->id, 'url' => route('results.show', $result)], 201);
    }

    public function result(Request $request, TestResult $result)
    {
        // Anonymous results are viewable by anyone with the (unguessable ULID) link; owned results only by owner/admin.
        $user = $request->user();
        if ($result->user_id && $result->user_id !== $user?->id && ! $user?->isAdmin()) {
            return response()->view('mcq.result-forbidden', [], 403);
        }
        $result->load('subjectBreakdown');

        return view('mcq.result', ['result' => $result]);
    }
}
