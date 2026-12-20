<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Calculation questions made from one template with only the numbers changed ("A population has standard deviation
 * 12. What is the standard error ... size 144?" and dozens like it). Google indexes a few of each and ignores the rest,
 * so in every group of 3 or more such questions the 2 with the longest explanations stay indexable and the others are
 * flagged is_template_copy: their pages are noindex and they are left out of the sitemaps. They stay on the site.
 *
 * Not flagged, because each question asks about something different: law lookups ("Article # of the Constitution
 * deals with"), number puzzles (series, odd one out, wrong number) and stems without any numbers (spelling).
 *
 * refresh() recomputes every flag; run it again (php artisan questions:mark-template-copies) after adding batches.
 */
class TemplateCopies
{
    public const KEEP = 2;
    public const MIN_GROUP = 3;

    public static function key(string $text): ?string
    {
        $t = mb_strtolower(preg_replace('/\s+/u', ' ', trim($text)));
        $key = preg_replace('/\d+(?:[.,]\d+)*/u', '#', $t);
        if (! str_contains($key, '#')
            || preg_match('/^(article|section|order|rule)\s+#/u', $key)
            || preg_match('/series|odd one out|wrong number/u', $key)) {
            return null;
        }

        return $key;
    }

    /** @return int number of questions flagged */
    public static function refresh(): int
    {
        $groups = [];
        DB::table('questions')->where('status', 'Approved')->select(['id', 'text', 'explanation'])->orderBy('id')
            ->chunk(5000, function ($rows) use (&$groups) {
                foreach ($rows as $row) {
                    $key = self::key((string) $row->text);
                    if ($key !== null) {
                        $groups[$key][] = [$row->id, strlen((string) $row->explanation)];
                    }
                }
            });

        $flag = [];
        foreach ($groups as $members) {
            if (count($members) < self::MIN_GROUP) {
                continue;
            }
            // Longest explanation first, then the oldest question.
            usort($members, fn ($a, $b) => [$b[1], $a[0]] <=> [$a[1], $b[0]]);
            foreach (array_slice($members, self::KEEP) as [$id]) {
                $flag[] = $id;
            }
        }

        // Plain table updates so updated_at (the sitemap lastmod) is not touched.
        DB::table('questions')->where('is_template_copy', true)->update(['is_template_copy' => false]);
        foreach (array_chunk($flag, 1000) as $ids) {
            DB::table('questions')->whereIn('id', $ids)->update(['is_template_copy' => true]);
        }

        return count($flag);
    }
}
