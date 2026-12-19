<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\JobPosting;
use App\Models\PracticeTest;
use App\Services\StudyStats;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function categories()
    {
        return view('public.categories', ['categories' => Category::coreFirst(Category::withStats())]);
    }

    public function quizzes()
    {
        return view('public.quizzes', ['categories' => Category::coreFirst(Category::orderBy('name')->get())]);
    }

    public function practiceTests(Request $request)
    {
        return $this->testsListing($request, 'Practice', 'Self-paced', 'Practice Tests',
            'Untimed, focused question sets to build mastery one subject at a time.');
    }

    public function mockTests(Request $request)
    {
        return $this->testsListing($request, 'Mock', 'Exam simulation', 'Mock Tests',
            'Realistic, timed tests modeled closely on real recruitment exam papers.');
    }

    public function assessments(Request $request)
    {
        return $this->testsListing($request, null, 'All formats', 'Assessments',
            'Every practice set and mock test on StudyCirclePak, in one place — filter by type, category or difficulty.');
    }

    /** Shared by the public listings and the dashboard "Mock Tests" page. */
    public static function filteredTests(Request $request, ?string $kind)
    {
        $kind ??= in_array($request->query('kind'), ['Practice', 'Mock'], true) ? $request->query('kind') : null;

        return PracticeTest::with('category')
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->when($request->query('category'), fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when(is_string($request->query('exam')) ? $request->query('exam') : null, fn ($q, $slug) => $q->whereHas('exam', fn ($e) => $e->where('slug', $slug)))
            ->when(in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard', 'Mixed'], true), fn ($q) => $q->where('difficulty', $request->query('difficulty')))
            ->orderBy('title')
            ->get();
    }

    private function testsListing(Request $request, ?string $kind, string $eyebrow, string $title, string $description)
    {
        return view('public.tests', [
            'tests' => self::filteredTests($request, $kind),
            'categories' => Category::orderBy('name')->get(),
            'eyebrow' => $eyebrow,
            'title' => $title,
            'description' => $description,
            'allowKindFilter' => $kind === null,
        ]);
    }

    /** All exams in three groups: competitive and aptitude exams, recruitment tests, university admission tests. */
    public function exams()
    {
        $exams = Exam::withOpenJobs()->withCount('tests')->orderBy('name')->get();
        [$universities, $others] = $exams->partition(fn (Exam $e) => $e->isUniversity());
        [$recruitment, $competitive] = $others->partition(fn (Exam $e) => $e->hasJobs());

        return view('public.exams', [
            'groups' => [
                ['Competitive & aptitude exams', 'CSS, PMS, HAT, GRE and law entrance tests: syllabus, guides and mock tests.', $competitive->values()],
                ['Recruitment tests', 'Commission and job tests (FPSC, NTS, SPSC, police, banking, teaching and more), with their latest job ads.', $recruitment->values()],
                ['University admission tests', 'Entry tests for BS and MS admissions.', $universities->sortBy(fn ($e) => array_search($e->slug, Exam::UNIVERSITY_SLUGS))->values()],
            ],
        ]);
    }

    public function jobs(Request $request)
    {
        $exams = Exam::withOpenJobs()->orderBy('name')->get();
        $group = is_string($request->query('group')) ? $exams->firstWhere('slug', $request->query('group')) : null;

        $postings = JobPosting::open()->with('exam')
            ->when($group, fn ($q) => $q->where('exam_id', $group->id))
            ->orderByDesc('posted_on')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('public.jobs', [
            'exams' => $exams,
            'postings' => $postings,
            'group' => $group,
        ]);
    }

    /** Exam pages used to live at /jobs/{slug}. */
    public function legacyExam(string $slug)
    {
        return redirect(Exam::where('slug', $slug)->firstOrFail()->url(), 301);
    }

    public function examDetail(string $slug)
    {
        $exam = Exam::where('slug', $slug)->firstOrFail();
        if ($exam->isUniversity()) {
            return redirect($exam->url(), 301); // university admission tests live under /admission-tests
        }

        return $this->examPage($exam);
    }

    public function admissionTest(string $slug)
    {
        $exam = Exam::where('slug', $slug)->firstOrFail();
        if (! $exam->isUniversity()) {
            return redirect($exam->url(), 301);
        }

        return $this->examPage($exam);
    }

    private function examPage(Exam $exam)
    {
        return view('public.job-detail', [
            'exam' => $exam,
            'tests' => PracticeTest::with('category')->where('exam_id', $exam->id)->orderBy('title')->get(),
            'postings' => JobPosting::open()->where('exam_id', $exam->id)->orderByDesc('posted_on')->orderByDesc('id')->take(20)->get(),
            'universities' => $exam->isUniversity()
                ? Exam::whereIn('slug', Exam::UNIVERSITY_SLUGS)->where('id', '!=', $exam->id)->withCount('tests')->get()
                    ->sortBy(fn ($e) => array_search($e->slug, Exam::UNIVERSITY_SLUGS))->values()
                : collect(),
        ]);
    }

    public function jobPosting(JobPosting $posting)
    {
        $posting->load('exam');

        return view('public.job-posting', [
            'posting' => $posting,
            'tests' => $posting->exam_id
                ? PracticeTest::with('category')->where('exam_id', $posting->exam_id)->orderBy('title')->take(4)->get()
                : collect(),
            'related' => JobPosting::open()->where('id', '!=', $posting->id)
                ->when($posting->exam_id, fn ($q) => $q->where('exam_id', $posting->exam_id))
                ->orderByDesc('posted_on')->take(5)->get(),
        ]);
    }

    public function leaderboard(Request $request)
    {
        return view('public.leaderboard', self::leaderboardData($request));
    }

    public static function leaderboardData(Request $request): array
    {
        $period = in_array($request->query('period'), ['daily', 'weekly', 'monthly', 'allTime'], true) ? $request->query('period') : 'weekly';

        return ['period' => $period, 'entries' => StudyStats::leaderboard($period, auth()->id())];
    }
}
