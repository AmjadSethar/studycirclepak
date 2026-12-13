<?php

namespace App\Support;

use App\Models\Question;
use GdImage;

/**
 * Draws StudyCirclePak social media images with GD, in the website's colors:
 * MCQ question/answer cards (square 1080x1080, portrait 1080x1350, vertical 1080x1920), the profile picture and the Facebook cover.
 * Everything is drawn at 2x and scaled down for smooth edges.
 */
class SocialCard
{
    private const S = 2; // supersampling factor

    private const C = [
        'brand600' => [37, 99, 235], 'brand700' => [29, 78, 216], 'brand50' => [239, 246, 255], 'brand100' => [219, 234, 254],
        'accent600' => [124, 58, 237],
        'slate900' => [15, 23, 42], 'slate800' => [30, 41, 59], 'slate700' => [51, 65, 85], 'slate500' => [100, 116, 139],
        'slate400' => [148, 163, 184], 'slate200' => [226, 232, 240], 'slate100' => [241, 245, 249], 'slate50' => [248, 250, 252],
        'white' => [255, 255, 255],
        'green50' => [236, 253, 245], 'green400' => [52, 211, 153], 'green500' => [16, 185, 129], 'green800' => [6, 95, 70],
    ];

    /** Category color (from the categories table) => [pill background, pill text], same tones as the website. */
    private const TONES = [
        'blue' => [[239, 246, 255], [37, 99, 235]], 'indigo' => [[238, 242, 255], [79, 70, 229]],
        'violet' => [[245, 243, 255], [124, 58, 237]], 'cyan' => [[236, 254, 255], [14, 116, 144]],
        'amber' => [[255, 251, 235], [180, 83, 9]], 'emerald' => [[236, 253, 245], [4, 120, 87]],
        'teal' => [[240, 253, 250], [15, 118, 110]], 'rose' => [[255, 241, 242], [190, 18, 60]],
        'orange' => [[255, 247, 237], [194, 65, 12]], 'pink' => [[253, 242, 248], [190, 24, 93]],
    ];

    private GdImage $im;
    private int $W;
    private int $H;
    private array $fonts;

    public function __construct()
    {
        $this->fonts = self::findFonts();
    }

    /** Segoe UI on Windows, DejaVu/Liberation on Linux. */
    public static function findFonts(): array
    {
        $sets = [
            ['C:/Windows/Fonts/segoeui.ttf', 'C:/Windows/Fonts/seguisb.ttf', 'C:/Windows/Fonts/segoeuib.ttf'],
            ['/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'],
            ['/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf', '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf', '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf'],
        ];
        foreach ($sets as [$reg, $semi, $bold]) {
            if (is_file($reg) && is_file($bold)) {
                return ['regular' => $reg, 'semibold' => is_file($semi) ? $semi : $bold, 'bold' => $bold];
            }
        }
        throw new \RuntimeException('No usable TrueType font found (looked for Segoe UI, DejaVu Sans, Liberation Sans).');
    }

    // ------------------------------------------------------------------ MCQ cards

    /**
     * @param  bool  $answer    false = question slide, true = answer slide (correct option highlighted + explanation)
     * @param  string  $shape  'square' 1080x1080 (Facebook), 'portrait' 1080x1350 (Instagram feed, 4:5),
     *                          'vertical' 1080x1920 (TikTok/Reels/Stories; keeps clear of the app overlay at the bottom)
     */
    public function mcq(Question $q, string $categoryName, ?string $categoryColor, bool $answer, string $shape, string $siteHost): GdImage
    {
        $vertical = $shape === 'vertical';
        $tall = $shape !== 'square';
        $this->canvas(1080, ['square' => 1080, 'portrait' => 1350, 'vertical' => 1920][$shape]);
        $this->verticalGradient(0, 0, $this->W, $this->H, self::C['brand50'], self::C['white']);

        $P = $vertical ? 80 : 64;
        $top = $vertical ? 150 : $P;
        $this->header($P, $top, $categoryName, $categoryColor);

        // Footer band (gradient, like the website's call-to-action box)
        $bandH = 136;
        $bandY = $vertical ? $this->H - 420 - $bandH : $this->H - $bandH;
        $this->horizontalGradient(0, $bandY, $this->W, $bandH, self::C['accent600'], self::C['brand600']);
        $left = $answer ? 'Practice more free MCQs' : 'Comment your answer below';
        $this->text($left, $P, $bandY + $bandH / 2, 30, 'semibold', 'white', 'middle');
        $this->text($siteHost, $this->W - $P, $bandY + $bandH / 2, 34, 'bold', 'white', 'middle', 'right');

        // Content block (eyebrow, question, options, explanation): shrink until it fits between header and footer.
        $areaTop = $top + 64 + 44;
        $areaBottom = $bandY - ($vertical ? 80 : 44);
        $width = $this->W - 2 * $P;
        $explanation = $answer ? self::shorten((string) $q->explanation, 420) : '';

        $layout = null;
        $sizes = [[54, 32, 28], [50, 31, 27], [46, 30, 26], [42, 29, 25], [40, 28, 24], [36, 27, 23], [34, 26, 22], [32, 25, 21], [30, 24, 20]];
        if ($vertical) {
            array_unshift($sizes, [66, 38, 32], [62, 36, 31], [58, 34, 30]);
        } elseif ($tall) {
            array_unshift($sizes, [60, 35, 30], [57, 34, 29]);
        }
        foreach ($sizes as [$qs, $os, $es]) {
            $layout = $this->mcqLayout($q, $width, $qs, $os, $es, $explanation);
            if ($layout['height'] <= $areaBottom - $areaTop) {
                break;
            }
        }
        if ($layout['height'] > $areaBottom - $areaTop && $explanation !== '') {
            // Still too tall at the smallest size: cut the explanation further.
            while ($layout['height'] > $areaBottom - $areaTop && mb_strlen($explanation) > 80) {
                $explanation = self::shorten($explanation, (int) (mb_strlen($explanation) * .8));
                $layout = $this->mcqLayout($q, $width, 30, 24, 20, $explanation);
            }
        }

        $y = $areaTop + max(0, (int) (($areaBottom - $areaTop - $layout['height']) / ($tall ? 2 : 3)));
        $this->text($answer ? 'ANSWER' : 'DAILY MCQ', $P, $y, 24, 'bold', $answer ? 'green500' : 'brand600', 'top');
        $this->drawMcq($q, $layout, $P, $y + 52, $width, $answer);

        return $this->finish();
    }

    private function mcqLayout(Question $q, int $width, int $qs, int $os, int $es, string $explanation): array
    {
        $qLines = $this->wrap(trim((string) $q->text), 'bold', $qs, $width);
        $qLh = (int) round($qs * 1.3);
        $height = 52 + count($qLines) * $qLh + 40; // eyebrow + question

        $keyD = (int) round($os * 1.6);
        $optTextW = $width - 32 - $keyD - 24 - 28;
        $oLh = (int) round($os * 1.3);
        $options = [];
        foreach (['A', 'B', 'C', 'D'] as $k) {
            $lines = $this->wrap(trim((string) $q->{'option_' . strtolower($k)}), 'semibold', $os, $optTextW);
            $h = max($keyD + 32, count($lines) * $oLh + 36);
            $options[$k] = ['lines' => $lines, 'h' => $h];
            $height += $h + 16;
        }

        $exp = null;
        if ($explanation !== '') {
            $eLh = (int) round($es * 1.4);
            $lines = $this->wrap($explanation, 'regular', $es, $width - 64);
            $exp = ['lines' => $lines, 'lh' => $eLh, 'h' => 32 + 30 + 12 + count($lines) * $eLh + 28];
            $height += 14 + $exp['h'];
        }

        return compact('qLines', 'qLh', 'qs', 'os', 'es', 'keyD', 'oLh', 'options', 'exp', 'height');
    }

    private function drawMcq(Question $q, array $L, int $x, int $y, int $width, bool $answer): void
    {
        foreach ($L['qLines'] as $i => $line) {
            $this->text($line, $x, $y + $i * $L['qLh'], $L['qs'], 'bold', 'slate900', 'top');
        }
        $y += count($L['qLines']) * $L['qLh'] + 40;

        $correct = strtoupper((string) $q->correct_answer);
        foreach ($L['options'] as $k => $o) {
            $isRight = $answer && $k === $correct;
            [$bg, $border, $bw] = $isRight ? ['green50', 'green400', 3] : ['white', 'slate200', 2];
            $this->roundRect($x, $y, $width, $o['h'], 22, $border);
            $this->roundRect($x + $bw, $y + $bw, $width - 2 * $bw, $o['h'] - 2 * $bw, 22 - $bw, $bg);

            $cx = $x + 24 + $L['keyD'] / 2;
            $cy = $y + $o['h'] / 2;
            [$keyBg, $keyFg] = $isRight ? ['green500', 'white'] : ($answer ? ['slate100', 'slate400'] : ['brand50', 'brand700']);
            $this->circle($cx, $cy, $L['keyD'], $keyBg);
            $this->text($k, $cx, $cy, (int) round($L['os'] * .78), 'bold', $keyFg, 'middle', 'center');

            $tx = $x + 24 + $L['keyD'] + 24;
            $textColor = $isRight ? 'green800' : ($answer ? 'slate500' : 'slate800');
            $ty = $y + ($o['h'] - count($o['lines']) * $L['oLh']) / 2;
            foreach ($o['lines'] as $i => $line) {
                $this->text($line, $tx, $ty + $i * $L['oLh'], $L['os'], 'semibold', $textColor, 'top');
            }
            $y += $o['h'] + 16;
        }

        if ($L['exp']) {
            $y += 14;
            $this->roundRect($x, $y, $width, $L['exp']['h'], 22, 'slate200');
            $this->roundRect($x + 2, $y + 2, $width - 4, $L['exp']['h'] - 4, 20, 'slate50');
            $this->text('Explanation', $x + 32, $y + 30, 24, 'bold', 'brand700', 'top');
            foreach ($L['exp']['lines'] as $i => $line) {
                $this->text($line, $x + 32, $y + 30 + 30 + 12 + $i * $L['exp']['lh'], $L['es'], 'regular', 'slate700', 'top');
            }
        }
    }

    private function header(int $x, int $y, string $categoryName, ?string $color): void
    {
        $this->logoTile($x, $y, 64);
        $this->text('StudyCirclePak', $x + 64 + 18, $y + 32, 36, 'bold', 'slate900', 'middle');

        [, $fg] = self::TONES[$color ?? ''] ?? self::TONES['blue'];
        $bg = array_map(fn ($c) => (int) round(255 + ($c - 255) * .14), $fg);
        $size = 24;
        $tw = $this->measure($categoryName, 'semibold', $size);
        $pw = $tw + 2 * 26;
        $this->roundRect($this->W - $x - $pw, $y + 32 - 26, $pw, 52, 26, $bg);
        $this->text($categoryName, $this->W - $x - $pw / 2, $y + 32, $size, 'semibold', $fg, 'middle', 'center');
    }

    // ------------------------------------------------------------------ Brand images

    /** Profile picture: the cap on solid brand blue. Platforms crop it to a circle, so the mark sits inside it. */
    public function profile(int $size = 1080): GdImage
    {
        $this->canvas($size, $size);
        $this->roundRect(0, 0, $size, $size, 0, 'brand600');
        $w = $size * .62; // cap is 44 x 33 units
        $this->cap(($size - $w) / 2, ($size - $w * 33 / 44) / 2, $w, 'white', 'brand600');

        return $this->finish();
    }

    /** Facebook cover (1640x624). Text stays in the middle so the mobile crop keeps it. */
    public function cover(string $tagline, string $statsLine, string $siteHost): GdImage
    {
        $this->canvas(1640, 624);
        $this->horizontalGradient(0, 0, $this->W, $this->H, self::C['accent600'], self::C['brand600']);
        // soft decorative circles
        $this->circle(160, 80, 420, [255, 255, 255, 116]);
        $this->circle(1500, 560, 520, [255, 255, 255, 118]);

        $title = 'StudyCirclePak';
        $tw = $this->measure($title, 'bold', 84);
        $tile = 96;
        $x = (int) (($this->W - ($tile + 28 + $tw)) / 2);
        $this->roundRect($x, 150, $tile, $tile, 24, 'white');
        $this->cap($x + $tile * .14, 150 + $tile * .16, $tile * .72, 'brand600');
        $this->text($title, $x + $tile + 28, 150 + $tile / 2, 84, 'bold', 'white', 'middle');

        $this->text($tagline, $this->W / 2, 330, 40, 'semibold', 'white', 'middle', 'center');
        $this->text($statsLine, $this->W / 2, 400, 30, 'regular', [224, 231, 255], 'middle', 'center');
        $pw = $this->measure($siteHost, 'bold', 30) + 64;
        $this->roundRect((int) (($this->W - $pw) / 2), 450, $pw, 64, 32, 'white');
        $this->text($siteHost, $this->W / 2, 482, 30, 'bold', 'brand700', 'middle', 'center');

        return $this->finish();
    }

    /**
     * YouTube channel banner, 2560x1440. Phones show only the centre 1546x423, so the logo,
     * name, tagline and address all sit inside that strip; the rest is background.
     */
    public function youtubeBanner(string $tagline, string $statsLine, string $siteHost): GdImage
    {
        $this->canvas(2560, 1440);
        $this->horizontalGradient(0, 0, $this->W, $this->H, self::C['accent600'], self::C['brand600']);
        $this->circle(420, 300, 900, [255, 255, 255, 116]);
        $this->circle(2200, 1180, 1100, [255, 255, 255, 118]);

        $top = (1440 - 423) / 2; // 508.5: top of the safe area
        $title = 'StudyCirclePak';
        $tw = $this->measure($title, 'bold', 100);
        $tile = 116;
        $x = (int) (($this->W - ($tile + 32 + $tw)) / 2);
        $this->roundRect($x, $top + 20, $tile, $tile, 28, 'white');
        $this->cap($x + $tile * .14, $top + 20 + $tile * .16, $tile * .72, 'brand600');
        $this->text($title, $x + $tile + 32, $top + 20 + $tile / 2, 100, 'bold', 'white', 'middle');

        $this->text($tagline, $this->W / 2, $top + 205, 46, 'semibold', 'white', 'middle', 'center');
        $this->text($statsLine, $this->W / 2, $top + 275, 34, 'regular', [224, 231, 255], 'middle', 'center');
        $pw = $this->measure($siteHost, 'bold', 34) + 72;
        $this->roundRect((int) (($this->W - $pw) / 2), $top + 318, $pw, 72, 36, 'white');
        $this->text($siteHost, $this->W / 2, $top + 354, 34, 'bold', 'brand700', 'middle', 'center');

        return $this->finish();
    }

    // ------------------------------------------------------------------ Drawing helpers (all in final pixels)

    private function canvas(int $w, int $h): void
    {
        $this->W = $w;
        $this->H = $h;
        $this->im = imagecreatetruecolor($w * self::S, $h * self::S);
        imagealphablending($this->im, true);
    }

    private function finish(): GdImage
    {
        $out = imagecreatetruecolor($this->W, $this->H);
        imagecopyresampled($out, $this->im, 0, 0, 0, 0, $this->W, $this->H, $this->W * self::S, $this->H * self::S);
        imagedestroy($this->im);

        return $out;
    }

    private function color(string|array $c): int
    {
        $rgb = is_array($c) ? $c : self::C[$c];

        return imagecolorallocatealpha($this->im, $rgb[0], $rgb[1], $rgb[2], $rgb[3] ?? 0);
    }

    private function verticalGradient(int $x, int $y, int $w, int $h, array $from, array $to): void
    {
        $S = self::S;
        for ($i = 0; $i < $h * $S; $i++) {
            $t = $i / max(1, $h * $S - 1);
            $c = imagecolorallocate($this->im, ...array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $t), $from, $to));
            imageline($this->im, $x * $S, $y * $S + $i, ($x + $w) * $S - 1, $y * $S + $i, $c);
        }
    }

    private function horizontalGradient(int $x, int $y, int $w, int $h, array $from, array $to): void
    {
        $S = self::S;
        for ($i = 0; $i < $w * $S; $i++) {
            $t = $i / max(1, $w * $S - 1);
            $c = imagecolorallocate($this->im, ...array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $t), $from, $to));
            imageline($this->im, $x * $S + $i, $y * $S, $x * $S + $i, ($y + $h) * $S - 1, $c);
        }
    }

    private function roundRect(float $x, float $y, float $w, float $h, float $r, string|array $color): void
    {
        $S = self::S;
        [$x, $y, $w, $h, $r] = array_map(fn ($v) => (int) round($v * $S), [$x, $y, $w, $h, $r]);
        $r = min($r, intdiv($w, 2), intdiv($h, 2));
        $c = $this->color($color);
        imagefilledrectangle($this->im, $x + $r, $y, $x + $w - $r - 1, $y + $h - 1, $c);
        imagefilledrectangle($this->im, $x, $y + $r, $x + $r - 1, $y + $h - $r - 1, $c);
        imagefilledrectangle($this->im, $x + $w - $r, $y + $r, $x + $w - 1, $y + $h - $r - 1, $c);
        foreach ([[$x + $r, $y + $r, 180, 270], [$x + $w - $r - 1, $y + $r, 270, 360], [$x + $r, $y + $h - $r - 1, 90, 180], [$x + $w - $r - 1, $y + $h - $r - 1, 0, 90]] as [$cx, $cy, $a, $b]) {
            imagefilledarc($this->im, $cx, $cy, 2 * $r, 2 * $r, $a, $b, $c, IMG_ARC_PIE);
        }
    }

    private function circle(float $cx, float $cy, float $d, string|array $color): void
    {
        $S = self::S;
        imagefilledellipse($this->im, (int) round($cx * $S), (int) round($cy * $S), (int) round($d * $S), (int) round($d * $S), $this->color($color));
    }

    private function logoTile(float $x, float $y, float $size): void
    {
        $this->roundRect($x, $y, $size, $size, $size * .22, 'brand600');
        $this->cap($x + $size * .14, $y + $size * .16, $size * .72, 'white');
    }

    /** The graduation cap from favicon.svg (64-unit grid), drawn into a box of $size at ($x, $y). */
    private function cap(float $x, float $y, float $size, string|array $color, string|array|null $gap = null): void
    {
        $S = self::S;
        $u = $size / 44; // the cap spans x 10..54, y 14..47 of the 64 grid
        $pt = fn ($px, $py) => [(int) round(($x + ($px - 10) * $u) * $S), (int) round(($y + ($py - 14) * $u) * $S)];
        $c = $this->color($color);
        $capPts = [[20, 29.5]];
        for ($a = 0; $a <= 20; $a++) {
            $t = $a / 20;
            $capPts[] = [20 + 24 * $t, 40 + 7 * sin(M_PI * $t)];
        }
        $capPts[] = [44, 29.5];
        $capPts[] = [32, 35.5];
        imagefilledpolygon($this->im, array_merge(...array_map(fn ($p) => $pt(...$p), $capPts)), $c);
        if ($gap !== null) { // a thin outline that separates the board from the body at large sizes
            imagefilledpolygon($this->im, array_merge(...array_map(fn ($p) => $pt(...$p), [[32, 11.6], [58.6, 25], [32, 38.4], [5.4, 25]])), $this->color($gap));
        }
        imagefilledpolygon($this->im, array_merge(...array_map(fn ($p) => $pt(...$p), [[32, 14], [54, 25], [32, 36], [10, 25]])), $c);
        imagesetthickness($this->im, max(1, (int) round(2.4 * $u * $S)));
        imageline($this->im, ...[...$pt(54, 25), ...$pt(54, 38), $c]);
        imagesetthickness($this->im, 1);
        [$dx, $dy] = $pt(54, 41);
        imagefilledellipse($this->im, $dx, $dy, (int) round(6 * $u * $S), (int) round(6 * $u * $S), $c);
    }

    /** Width of $text in final pixels. */
    private function measure(string $text, string $weight, float $px): float
    {
        $b = imagettfbbox($px * self::S * .75, 0, $this->fonts[$weight], $text);

        return (max($b[2], $b[4]) - min($b[0], $b[6])) / self::S;
    }

    /**
     * Draws one line. $valign 'top' puts the top of capital letters near $y; 'middle' centers them on $y.
     */
    private function text(string $text, float $x, float $y, float $px, string $weight, string|array $color, string $valign = 'top', string $align = 'left'): void
    {
        $S = self::S;
        $w = $this->measure($text, $weight, $px);
        if ($align === 'center') {
            $x -= $w / 2;
        } elseif ($align === 'right') {
            $x -= $w;
        }
        $capH = $px * .72; // cap height of the UI fonts used
        $baseline = $valign === 'middle' ? $y + $capH / 2 : $y + $px * .95;
        imagettftext($this->im, $px * $S * .75, 0, (int) round($x * $S), (int) round($baseline * $S), $this->color($color), $this->fonts[$weight], $text);
    }

    /** Greedy word wrap to $maxW final pixels; very long words are split. */
    private function wrap(string $text, string $weight, float $px, float $maxW): array
    {
        $lines = [];
        foreach (preg_split("/\R/u", $text) as $para) {
            $line = '';
            foreach (preg_split('/\s+/u', trim($para), -1, PREG_SPLIT_NO_EMPTY) as $word) {
                $try = $line === '' ? $word : "$line $word";
                if ($this->measure($try, $weight, $px) <= $maxW) {
                    $line = $try;
                    continue;
                }
                if ($line !== '') {
                    $lines[] = $line;
                }
                while ($this->measure($word, $weight, $px) > $maxW && mb_strlen($word) > 1) {
                    $cut = mb_strlen($word) - 1;
                    while ($cut > 1 && $this->measure(mb_substr($word, 0, $cut), $weight, $px) > $maxW) {
                        $cut--;
                    }
                    $lines[] = mb_substr($word, 0, $cut);
                    $word = mb_substr($word, $cut);
                }
                $line = $word;
            }
            if ($line !== '') {
                $lines[] = $line;
            }
        }

        return $lines ?: [''];
    }

    /** Cuts $text to about $max characters, at a sentence or word end, adding an ellipsis. */
    public static function shorten(string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        $cut = mb_substr($text, 0, $max);
        $dot = mb_strrpos($cut, '. ');
        if ($dot !== false && $dot > $max * .5) {
            return mb_substr($cut, 0, $dot + 1);
        }

        return rtrim(mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')), ' ,;:') . '…';
    }
}
