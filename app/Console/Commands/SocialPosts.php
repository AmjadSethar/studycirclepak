<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Question;
use App\Support\SocialCard;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Makes ready-to-upload social media posts from the question bank:
 *   php artisan social:posts              3 new MCQs, each from a different subject
 *   php artisan social:posts --count=2    how many
 *   php artisan social:posts --category=mathematics
 *   php artisan social:posts --id=123     a specific question (even if posted before)
 *
 * Output: social-posts/<date>/<n>-<subject>/ with question + answer images named by where they go (facebook-post,
 * instagram-post, reel-story, tiktok-post) and a caption per platform. Questions used are remembered in
 * social-posts/posted.json so they are not repeated.
 */
class SocialPosts extends Command
{
    protected $signature = 'social:posts {--count=3} {--category=} {--id=*} {--date= : Folder date (Y-m-d), to prepare posts for a later day}';

    protected $description = 'Make daily MCQ images and captions for Facebook, Instagram and TikTok';

    /** Questions in these scripts need right-to-left text shaping, which GD cannot do. */
    private const SKIP_CATEGORIES = ['urdu'];

    public function handle(): int
    {
        $date = (string) ($this->option('date') ?: now()->format('Y-m-d'));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || ! strtotime($date)) {
            $this->error('--date must look like 2026-12-13.');

            return self::FAILURE;
        }
        $base = base_path('social-posts');
        $logFile = "$base/posted.json";
        $posted = is_file($logFile) ? json_decode((string) file_get_contents($logFile), true) : [];

        $questions = $this->pick($posted);
        if ($questions->isEmpty()) {
            $this->error('No suitable questions found.');

            return self::FAILURE;
        }

        $site = rtrim((string) config('app.social_site_url', 'https://studycirclepak.com'), '/');
        $host = parse_url($site, PHP_URL_HOST);
        $total = (int) (floor(Question::approved()->count() / 1000) * 1000);
        $card = new SocialCard();
        $dayDir = "$base/$date";
        $want = $this->option('id') ? $questions->count() : max(1, (int) $this->option('count'));

        $n = -1;
        foreach ($questions->values() as $q) {
            if ($n + 1 >= $want) {
                break;
            }
            // Local question ids differ from the live site's, so the link is looked up on the live site by its text.
            $link = $this->liveLink($q, $site);
            if ($link === null) {
                $this->warn('  Skipped (not found on the live site): ' . Str::limit($q->text, 70));

                continue;
            }
            $n++;
            $category = $q->category;
            $dir = sprintf('%s/%d-%s-q%d', $dayDir, $n + 1, $category->slug, $q->id);
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            // File name prefix => image shape. Named by where they are posted.
            $targets = ['facebook-post' => 'square', 'instagram-post' => 'portrait', 'reel-story' => 'vertical', 'tiktok-post' => 'vertical'];
            foreach (array_unique($targets) as $shape) {
                foreach (['1-question' => false, '2-answer' => true] as $name => $answer) {
                    $img = $card->mcq($q, $category->name, $category->color, $answer, $shape, $host);
                    foreach (array_keys($targets, $shape, true) as $prefix) {
                        imagepng($img, "$dir/$prefix-$name.png", 6);
                    }
                }
            }
            foreach ($this->captions($q, $category, $link, $site, $total) as $platform => $text) {
                file_put_contents("$dir/$platform-caption.txt", $text);
            }
            $posted[] = $q->id;
            $this->line("  <info>✓</info> {$category->name}: " . Str::limit($q->text, 70) . "  ($dir)");
        }

        file_put_contents($logFile, json_encode(array_values(array_unique($posted))));
        $this->newLine();
        $this->info('Done. Open: ' . str_replace('/', DIRECTORY_SEPARATOR, $dayDir));

        return self::SUCCESS;
    }

    private function pick(array $posted)
    {
        $ids = array_filter(array_map('intval', (array) $this->option('id')));
        if ($ids) {
            return Question::with('category')->whereIn('id', $ids)->get()->sortBy(fn ($q) => array_search($q->id, $ids))->values();
        }

        $query = Question::approved()->with('category')
            ->whereNotIn('id', $posted ?: [0])
            // Numbers-only template copies are noindex; link to questions Google can show instead.
            ->where('is_template_copy', false)
            ->whereNotNull('explanation')->where('explanation', '!=', '')
            ->whereRaw('CHAR_LENGTH(text) <= 220')
            ->whereRaw('GREATEST(CHAR_LENGTH(option_a), CHAR_LENGTH(option_b), CHAR_LENGTH(option_c), CHAR_LENGTH(option_d)) <= 70')
            ->where('text', 'not like', "%\n%")
            ->whereHas('category', fn ($c) => $c->whereNotIn('slug', self::SKIP_CATEGORIES));
        if ($slug = $this->option('category')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $slug));
        }

        // A few random candidates per subject, then one per subject (core subjects get most of the picks).
        $candidates = $query->inRandomOrder()->limit(400)->get()
            ->reject(fn ($q) => preg_match('/[\x{0590}-\x{08FF}]/u', $q->text . $q->option_a . $q->option_b . $q->option_c . $q->option_d . $q->explanation));
        $count = max(1, (int) $this->option('count'));
        $core = $candidates->filter(fn ($q) => in_array($q->category->slug, Category::CORE, true));
        $pool = $this->option('category') ? $candidates : ($core->count() >= $count ? $core : $candidates);

        // One per subject first; the rest follow as spares for questions that are not on the live site.
        $picked = $pool->unique('category_id')->take($count);

        return $picked->concat($pool->whereNotIn('id', $picked->pluck('id')))->values();
    }

    /** The question's URL on the live site, found by exact text through its search box; null if it is not there. */
    private function liveLink(Question $q, string $site): ?string
    {
        $text = preg_replace('/\s+/u', ' ', trim((string) $q->text));
        try {
            $found = Http::timeout(20)->retry(2, 1000)->get("$site/search/suggest", ['q' => $text])->json('questions') ?? [];
        } catch (\Throwable $e) {
            $this->warn('  Live site search failed: ' . $e->getMessage());

            return null;
        }
        foreach ($found as $item) {
            if (preg_replace('/\s+/u', ' ', trim((string) ($item['title'] ?? ''))) === $text && ! empty($item['url'])) {
                return $item['url'];
            }
        }

        return null;
    }

    /** @return array<string,string> platform => caption */
    private function captions(Question $q, Category $category, string $link, string $site, int $total): array
    {
        $options = collect(['A', 'B', 'C', 'D'])->map(fn ($k) => "$k) " . trim($q->{'option_' . strtolower($k)}))->implode("\n");
        $count = number_format($total) . '+';
        $tag = '#' . Str::studly(preg_replace('/[^A-Za-z0-9 ]/', ' ', $category->name));
        $extra = [
            'general-knowledge' => '#GK', 'english' => '#EnglishGrammar', 'mathematics' => '#Maths', 'everyday-science' => '#Science',
            'analytical-reasoning' => '#IQ', 'verbal-reasoning' => '#IQ', 'current-affairs' => '#Pakistan',
        ][$category->slug] ?? '';
        $hashtags = preg_replace('/\s+/', ' ', "#StudyCirclePak #MCQs $tag $extra #CSS #PMS #FPSC #PPSC #SPSC #NTS #CompetitiveExams #Pakistan");
        $question = trim($q->text);

        $facebook = <<<TXT
        📚 Daily MCQ · {$category->name}

        {$question}

        {$options}

        🤔 Comment your answer! Swipe to the 2nd picture for the answer and explanation.

        ✅ This MCQ with explanation: {$link}
        📖 {$count} free MCQs with answers for CSS, PMS, FPSC, PPSC, SPSC, NTS and more: {$site}

        {$hashtags}
        TXT;

        $instagram = <<<TXT
        📚 Daily MCQ · {$category->name}

        {$question}

        {$options}

        🤔 Comment your answer, then swipe ➡️ for the answer and explanation.

        📖 {$count} free MCQs with answers for CSS, PMS, FPSC, PPSC, SPSC, NTS and more.
        🔗 Link in bio: studycirclepak.com

        {$hashtags}
        TXT;

        $tiktok = <<<TXT
        {$question} 🤔 Comment your answer, swipe for the explanation! Free MCQs: studycirclepak.com
        #StudyCirclePak #MCQs {$tag} #PPSC #CSS #LearnOnTikTok
        TXT;

        return ['facebook' => $facebook . "\n", 'instagram' => $instagram . "\n", 'tiktok' => $tiktok . "\n"];
    }
}
