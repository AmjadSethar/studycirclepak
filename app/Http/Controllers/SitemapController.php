<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\JobPosting;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * XML sitemaps built from the database:
 *   /sitemap.xml                 → sitemap index
 *   /sitemaps/pages.xml          → static pages, categories, tests, exam groups, job postings
 *   /sitemaps/topics.xml         → every topic page (with its paginated pages)
 *   /sitemaps/questions-N.xml    → individual question pages, 5,000 per file
 * Cached for an hour; new or edited questions appear after the cache expires.
 */
class SitemapController extends Controller
{
    private const PER_FILE = 5000;
    private const TTL = 3600;

    public function index(): Response
    {
        $xml = Cache::remember('sitemap:index', self::TTL, function () {
            $parts = ['pages', 'topics'];
            $files = (int) ceil(Question::approved()->count() / self::PER_FILE);
            for ($i = 1; $i <= $files; $i++) {
                $parts[] = "questions-$i";
            }
            $now = now()->toAtomString();
            $body = '';
            foreach ($parts as $part) {
                $body .= '<sitemap><loc>' . e(route('sitemap.part', $part)) . "</loc><lastmod>$now</lastmod></sitemap>\n";
            }

            return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . $body . '</sitemapindex>';
        });

        return $this->xml($xml);
    }

    public function show(string $name): Response
    {
        $xml = Cache::remember("sitemap:$name", self::TTL, function () use ($name) {
            $urls = match (true) {
                $name === 'pages' => $this->pageUrls(),
                $name === 'topics' => $this->topicUrls(),
                default => $this->questionUrls((int) substr($name, strlen('questions-'))),
            };
            abort_if($urls === [], 404);

            $body = '';
            foreach ($urls as [$loc, $lastmod, $priority]) {
                $body .= '<url><loc>' . e($loc) . '</loc>'
                    . ($lastmod ? "<lastmod>$lastmod</lastmod>" : '')
                    . "<priority>$priority</priority></url>\n";
            }

            return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . $body . '</urlset>';
        });

        return $this->xml($xml);
    }

    /** @return array<int, array{0:string,1:?string,2:string}> */
    private function pageUrls(): array
    {
        $urls = [[route('home'), null, '1.0']];
        foreach (['mcqs', 'categories', 'quizzes', 'practice-tests', 'mock-tests', 'assessments', 'jobs', 'leaderboard', 'law', 'hat', 'gre', 'practice', 'about', 'contact', 'faq', 'privacy', 'terms'] as $name) {
            $urls[] = [route($name), null, in_array($name, ['mcqs', 'categories', 'quizzes', 'practice-tests', 'mock-tests'], true) ? '0.9' : '0.5'];
        }
        foreach (Category::orderBy('name')->get() as $category) {
            $urls[] = [route('mcqs', $category->slug), null, '0.9'];
        }
        foreach (array_keys(Category::CURRENT_AFFAIRS_SECTIONS) as $section) {
            $urls[] = [route('current-affairs', $section), null, '0.9'];
        }
        foreach (PracticeTest::orderBy('id')->get(['slug', 'updated_at']) as $test) {
            $urls[] = [route('tests.show', $test->slug), $test->updated_at?->toDateString(), '0.7'];
        }
        foreach (Exam::orderBy('id')->get(['slug', 'updated_at']) as $exam) {
            $urls[] = [route('jobs.show', $exam->slug), $exam->updated_at?->toDateString(), '0.6'];
        }
        // Open job postings, plus closed ones from the last 90 days (still useful while results are pending).
        foreach (JobPosting::where(fn ($q) => $q->open())->orWhereDate('posted_on', '>=', today()->subDays(90))
            ->orderByDesc('posted_on')->get(['slug', 'updated_at', 'status', 'last_date']) as $posting) {
            $urls[] = [route('jobs.posting', $posting->slug), $posting->updated_at?->toDateString(), $posting->isOpen() ? '0.8' : '0.4'];
        }

        return $urls;
    }

    private function topicUrls(): array
    {
        $urls = [];
        $categories = Category::all()->keyBy('id');
        foreach (Subject::orderBy('category_id')->orderBy('name')->get() as $topic) {
            $category = $categories[$topic->category_id] ?? null;
            $count = $category ? $topic->questions()->count() : 0;
            if ($count === 0) {
                continue;
            }
            $lastmod = $topic->questions()->max('updated_at');
            $lastmod = $lastmod ? substr((string) $lastmod, 0, 10) : null;
            $url = route('mcqs.topic', [$category->slug, $topic->slug]);
            $urls[] = [$url, $lastmod, '0.8'];
            $pages = (int) ceil($count / McqController::TOPIC_PER_PAGE);
            for ($p = 2; $p <= $pages; $p++) {
                $urls[] = ["$url?page=$p", $lastmod, '0.6'];
            }
        }

        return $urls;
    }

    private function questionUrls(int $file): array
    {
        if ($file < 1) {
            return [];
        }

        return Question::approved()->orderBy('id')
            ->skip(($file - 1) * self::PER_FILE)->take(self::PER_FILE)
            ->get(['id', 'text', 'updated_at'])
            ->map(fn (Question $q) => [$q->url(), $q->updated_at?->toDateString(), '0.6'])
            ->all();
    }

    private function xml(string $xml): Response
    {
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
