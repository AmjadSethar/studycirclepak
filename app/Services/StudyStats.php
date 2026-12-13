<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\QuestionSubmission;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Business logic ported from the Express API (me.ts, tests.ts, leaderboard.ts, practice.ts). */
class StudyStats
{
    /** questionsAttempted / averageScore / accuracy / testsCompleted for a user. */
    public static function userStats(User $user): array
    {
        $agg = TestResult::where('user_id', $user->id)
            ->selectRaw('COALESCE(SUM(total_questions),0) as q, AVG(score) as s, AVG(accuracy) as a, COUNT(*) as c')
            ->first();

        return [
            'questionsAttempted' => (int) $agg->q,
            'averageScore' => (int) round((float) $agg->s),
            'accuracy' => (int) round((float) $agg->a),
            'testsCompleted' => (int) $agg->c,
        ];
    }

    /** Data for the dashboard home + "Continue Learning". */
    public static function dashboard(User $user): array
    {
        $recent = TestResult::with('subjectBreakdown')->where('user_id', $user->id)->orderByDesc('taken_at')->take(4)->get();
        // Newest tests first, one per exam set (HAT, GRE, ...), so new sets show up here without one filling the list.
        $recommended = PracticeTest::with('category')->orderByDesc('id')->take(40)->get()
            ->unique(fn ($t) => $t->exam_id ? "exam-{$t->exam_id}" : "test-{$t->id}")->take(4)->values();

        return [
            'stats' => self::userStats($user),
            'recentTests' => $recent,
            'recommendedTests' => $recommended,
            // The insight card's suggestion for a newcomer: the first general practice test.
            'starterTest' => PracticeTest::where('kind', 'Practice')->whereNull('exam_id')->orderBy('id')->first(),
            'weakSubjects' => $recent->flatMap(fn ($r) => $r->weakAreas())->unique()->take(4)->values()->all(),
            'strongSubjects' => $recent->flatMap(fn ($r) => $r->strongAreas())->unique()->take(4)->values()->all(),
            'hasActivity' => $recent->isNotEmpty(),
        ];
    }

    /** Aggregated accuracy by subject across all of a user's results. */
    public static function performance(User $user): array
    {
        $history = TestResult::with('subjectBreakdown')->where('user_id', $user->id)->orderByDesc('taken_at')->get();

        $bySubject = [];
        foreach ($history as $result) {
            foreach ($result->subjectBreakdown as $s) {
                $bySubject[$s->subject] ??= ['correct' => 0, 'total' => 0];
                $bySubject[$s->subject]['correct'] += $s->correct;
                $bySubject[$s->subject]['total'] += $s->total;
            }
        }
        $breakdown = collect($bySubject)->map(fn ($s, $subject) => [
            'subject' => $subject,
            'correct' => $s['correct'],
            'total' => $s['total'],
            'accuracy' => $s['total'] > 0 ? (int) round($s['correct'] / $s['total'] * 100) : 0,
        ])->values();

        $totalCorrect = $breakdown->sum('correct');
        $totalQuestions = $breakdown->sum('total');

        return [
            'overallAccuracy' => $totalQuestions > 0 ? (int) round($totalCorrect / $totalQuestions * 100) : 0,
            'subjectBreakdown' => $breakdown->all(),
            'weakAreas' => $breakdown->where('accuracy', '<', 70)->pluck('subject')->values()->all(),
            'strongAreas' => $breakdown->where('accuracy', '>=', 85)->pluck('subject')->values()->all(),
            'history' => $history,
        ];
    }

    /** Badges with an `earned` flag computed from the user's activity. */
    public static function badges(User $user): Collection
    {
        $results = TestResult::where('user_id', $user->id)->get(['total_questions', 'score']);
        $ctx = [
            'testCount' => $results->count(),
            'totalQuestions' => (int) $results->sum('total_questions'),
            'bestScore' => (int) $results->max('score'),
            'streak' => $user->currentStreak(),
            'approvedSubmissions' => QuestionSubmission::where('submitted_by_id', $user->id)->where('status', 'Approved')->count(),
        ];

        $criteria = [
            'first-test' => fn ($c) => $c['testCount'] >= 1,
            '100-questions' => fn ($c) => $c['totalQuestions'] >= 100,
            '7-day-streak' => fn ($c) => $c['streak'] >= 7,
            '500-questions' => fn ($c) => $c['totalQuestions'] >= 500,
            'perfect-score' => fn ($c) => $c['bestScore'] >= 100,
            '30-day-streak' => fn ($c) => $c['streak'] >= 30,
            '1000-questions' => fn ($c) => $c['totalQuestions'] >= 1000,
            'community-contributor' => fn ($c) => $c['approvedSubmissions'] >= 5,
        ];

        return Badge::orderBy('id')->get()->map(function (Badge $badge) use ($criteria, $ctx) {
            $badge->earned = isset($criteria[$badge->key]) && $criteria[$badge->key]($ctx);

            return $badge;
        });
    }

    public static function leaderboard(string $period, ?int $currentUserId): array
    {
        $cutoff = match ($period) {
            'daily' => now()->startOfDay(),
            'weekly' => now()->subDays(7),
            'monthly' => now()->startOfMonth(),
            default => null, // allTime
        };

        $rows = TestResult::query()
            ->whereNotNull('user_id')
            ->where('ranked', true)
            ->when($cutoff, fn ($q) => $q->where('taken_at', '>=', $cutoff))
            ->groupBy('user_id')
            ->selectRaw('user_id, SUM(correct) as score, COUNT(*) as tests, AVG(accuracy) as accuracy')
            ->orderByDesc('score')
            ->take(15)
            ->get();

        $users = User::whereIn('id', $rows->pluck('user_id'))->get()->keyBy('id');
        $entries = [];
        foreach ($rows as $i => $row) {
            $user = $users->get($row->user_id);
            if (! $user) {
                continue;
            }
            $isCurrent = $currentUserId === $user->id;
            $entries[] = [
                'rank' => $i + 1,
                'username' => self::username($user->name) . ($isCurrent ? ' (You)' : ''),
                'score' => (int) $row->score,
                'testsCompleted' => (int) $row->tests,
                'accuracy' => (int) round((float) $row->accuracy),
                'isCurrentUser' => $isCurrent,
            ];
        }

        return $entries;
    }

    /** "Ahmed Raza" => "ahmed_r" */
    public static function username(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: ['user'];
        $first = mb_strtolower($parts[0] ?: 'user');
        $lastInitial = count($parts) > 1 ? mb_strtolower(mb_substr(end($parts), 0, 1)) : '';

        return $lastInitial ? "{$first}_{$lastInitial}" : $first;
    }

    /** Random approved questions matching the filters; falls back to the whole approved pool if none match. */
    public static function pickQuestions(?string $categorySlug, ?string $subject, string $difficulty, int $count): Collection
    {
        $query = Question::approved()
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($subject, fn ($q) => $q->where('subject', $subject))
            ->when($difficulty !== 'Mixed', fn ($q) => $q->where('difficulty', $difficulty));

        $questions = $query->inRandomOrder()->take($count)->get();
        if ($questions->isEmpty()) {
            $questions = Question::approved()->inRandomOrder()->take($count)->get();
        }

        return $questions;
    }

    /**
     * Scores a sitting and stores the result. $questionIds come from the server-side sitting (see App\Support\Sitting);
     * $answers maps question id => "A".."D" or null. Questions that are no longer approved are left out of the score.
     */
    public static function submit(?User $user, ?PracticeTest $test, string $title, array $questionIds, array $answers, int $seconds, bool $ranked = true): TestResult
    {
        $questions = Question::approved()->whereIn('id', $questionIds)->get()->keyBy('id');
        $questionIds = array_values(array_filter(array_unique($questionIds), fn ($id) => $questions->has($id)));

        $correct = $incorrect = $skipped = 0;
        $bySubject = [];
        foreach ($questionIds as $id) {
            $question = $questions->get($id);
            if (! $question) {
                continue;
            }
            $selected = $answers[$id] ?? null;
            $bySubject[$question->subject] ??= ['correct' => 0, 'total' => 0];
            $bySubject[$question->subject]['total']++;

            if (! $selected) {
                $skipped++;
            } elseif ($selected === $question->correct_answer) {
                $correct++;
                $bySubject[$question->subject]['correct']++;
            } else {
                $incorrect++;
            }
        }

        $total = count($questionIds); // == correct + incorrect + skipped

        return DB::transaction(function () use ($user, $test, $title, $total, $correct, $incorrect, $skipped, $seconds, $bySubject, $questions, $answers, $ranked) {
            $result = TestResult::create([
                'user_id' => $user?->id,
                'test_id' => $test?->id,
                'test_title' => $title,
                'taken_at' => now(),
                'score' => $total > 0 ? (int) round($correct / $total * 100) : 0,
                'total_questions' => $total,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'skipped' => $skipped,
                'accuracy' => $total > 0 ? (int) round($correct / (($correct + $incorrect) ?: 1) * 100) : 0,
                'time_taken_seconds' => $seconds,
                'ranked' => $ranked && $user !== null,
            ]);
            foreach ($bySubject as $subject => $s) {
                $result->subjectBreakdown()->create([
                    'subject' => $subject,
                    'correct' => $s['correct'],
                    'total' => $s['total'],
                    'accuracy' => $s['total'] > 0 ? (int) round($s['correct'] / $s['total'] * 100) : 0,
                ]);
            }

            // Per-question answer stats for the question bank.
            foreach ($questions as $id => $question) {
                if (! empty($answers[$id])) {
                    $question->increment('times_answered', 1, $answers[$id] === $question->correct_answer ? ['times_correct' => DB::raw('times_correct + 1')] : []);
                }
            }

            $test?->increment('attempts');
            if ($user) {
                $user->recordActivity(); // daily streak
                // XP only for ranked (timed, server-verified) results, scaled by real correct answers.
                if ($ranked && $correct > 0) {
                    $user->increment('xp', $correct * 2);
                }
            }

            return $result;
        });
    }
}
