<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * One practice session or timed test, as handed out by the server.
 *
 * The question ids, test and start time are kept in the visitor's session under a random token.
 * A submission is scored only against that list, only once, and with the server's own clock —
 * so a script can't post 200 hand-picked question ids with known answers.
 */
class Sitting
{
    private const KEY = 'sittings';
    private const MAX_OPEN = 5;          // a few tabs at once is fine; older ones expire
    private const MAX_AGE = 6 * 3600;    // seconds

    /** Practice answers are shown in the browser, so only timed tests can count toward the leaderboard. */
    public const MIN_SECONDS_PER_QUESTION = 3;

    /** @param array<int,int> $questionIds */
    public static function start(array $questionIds, ?int $testId, string $title, string $mode): string
    {
        $token = Str::random(40);
        $open = collect(session(self::KEY, []))
            ->filter(fn ($s) => ($s['at'] ?? 0) > time() - self::MAX_AGE)
            ->sortByDesc('at')
            ->take(self::MAX_OPEN - 1)
            ->all();
        $open[$token] = ['ids' => array_values($questionIds), 'test_id' => $testId, 'title' => $title, 'mode' => $mode, 'at' => time()];
        session([self::KEY => $open]);

        return $token;
    }

    /** Removes and returns the sitting, or null if it is unknown, already submitted or expired. */
    public static function pull(string $token): ?array
    {
        $open = session(self::KEY, []);
        $sitting = $open[$token] ?? null;
        unset($open[$token]);
        session([self::KEY => $open]);

        if (! $sitting || $sitting['at'] < time() - self::MAX_AGE) {
            return null;
        }

        return $sitting;
    }
}
