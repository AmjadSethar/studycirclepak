<?php

/*
 * Fallbacks for hosts whose PHP is built without the mbstring extension (the live server).
 *
 * symfony/polyfill-mbstring (installed with Laravel) defines most mb_* functions, but not mb_split()
 * and mb_strimwidth(). Laravel's Str::title()/headline()/limit() and the console output library
 * (termwind, used by every artisan command) call them, so we define them globally when missing.
 * Loaded from bootstrap/app.php, so both web requests and artisan commands get them.
 */

if (! function_exists('mb_split')) {
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        return preg_split('/'.str_replace('/', '\/', $pattern).'/u', $string, $limit);
    }
}

if (! function_exists('mb_strimwidth')) {
    function mb_strimwidth(string $string, int $start, int $width, string $trim_marker = '', ?string $encoding = null): string
    {
        $string = mb_substr($string, $start, null, 'UTF-8');
        if (mb_strwidth($string, 'UTF-8') <= $width) {
            return $string;
        }

        $budget = $width - mb_strwidth($trim_marker, 'UTF-8');
        $out = '';
        $used = 0;
        foreach (preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY) as $char) {
            $w = mb_strwidth($char, 'UTF-8');
            if ($used + $w > $budget) {
                break;
            }
            $out .= $char;
            $used += $w;
        }

        return $out.$trim_marker;
    }
}
