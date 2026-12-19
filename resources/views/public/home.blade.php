@extends('layouts.public')

@section('title', 'Free MCQs and Mock Tests for CSS, PPSC, NTS')
@section('description', 'Free MCQs with explanations and mock tests for CSS, PMS, FPSC, PPSC, SPSC, NTS and job tests. Practise, find weak areas and track your progress.')

@php
    $examples = ['General Knowledge', 'English', 'Mathematics', 'Computer Science', 'Current Affairs', 'Pakistan Studies', 'Islamiat', 'Everyday Science'];
    $steps = [
        ['list-check', 'Choose a subject', 'Pick from 10+ categories and exam-specific tracks tailored to your goal.'],
        ['journal-check', 'Practice MCQs', 'Work through curated questions with instant feedback and explanations.'],
        ['clipboard-check', 'Take mock tests', 'Simulate the real exam with realistic timing and question patterns.'],
        ['graph-up-arrow', 'Track your progress', 'Watch your accuracy and score improve with detailed analytics.'],
    ];
    $why = [
        ['droplet-half', 'Large Question Repository', 'Thousands of MCQs across every major subject and exam category.'],
        ['clipboard-check', 'Realistic Practice Tests', 'Timed tests modeled closely on real recruitment exam papers.'],
        ['bar-chart', 'Performance Analytics', 'Subject-wise breakdowns that show exactly where you stand.'],
        ['people', 'Member Submissions', 'Members can submit questions too; each one is reviewed before it goes live.'],
        ['bullseye', 'Personalized Preparation', 'Recommendations based on your recent accuracy and history.'],
        ['graph-up-arrow', 'Progress Tracking', 'Streaks, XP and milestones that keep your preparation on track.'],
    ];
@endphp

@push('head')
{{-- Organization + WebSite: tells search engines (and AI overviews) what this site is, so it is not confused with
     other "Study Circle" channels or academies. --}}
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => [
    array_filter([
        '@type' => 'Organization',
        '@id' => url('/') . '#organization',
        'name' => 'StudyCirclePak',
        'alternateName' => ['Study Circle Pak', 'studycirclepak.com'],
        'url' => url('/'),
        'logo' => asset('apple-touch-icon.png'),
        'description' => 'StudyCirclePak (studycirclepak.com) is a free online MCQ and mock test website for Pakistani competitive exams and job tests, including CSS, PMS, FPSC, PPSC, SPSC, NTS, HEC HAT and GRE, with explanations and progress tracking.',
        'areaServed' => ['@type' => 'Country', 'name' => 'Pakistan'],
        'sameAs' => array_column(config('app.social', []), 2) ?: null,
    ]),
    [
        '@type' => 'WebSite',
        '@id' => url('/') . '#website',
        'name' => 'StudyCirclePak',
        'alternateName' => 'Study Circle Pak',
        'url' => url('/'),
        'inLanguage' => 'en',
        'publisher' => ['@id' => url('/') . '#organization'],
    ],
]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5 py-lg-6">
            <div class="row g-5 align-items-center py-lg-4">
                <div class="col-lg-6">
                    <span class="sc-badge solid-brand"><i class="bi bi-stars"></i> Free MCQs with answers · No sign-up needed</span>
                    <h1 class="mt-4">Prepare Smarter with Free MCQs and Mock Tests</h1>
                    <p class="mt-4 fs-5 text-slate-600 lh-relaxed" style="max-width: 36rem;">
                        Practice thousands of MCQs with explanations for CSS, PMS, FPSC, PPSC, SPSC, NTS and other job tests, prepare for the HEC HAT for MS/MPhil, take realistic mock tests, find your weak areas and track your progress.
                    </p>
                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="{{ route('practice.session', ['difficulty' => 'Mixed', 'count' => 10]) }}" rel="nofollow" class="btn btn-primary btn-lg"><i class="bi bi-lightning-charge"></i> Start a 10-Question Warm-Up</a>
                        <a href="{{ route('mcqs') }}" class="btn btn-outline btn-lg">Explore MCQs</a>
                    </div>
                    <div class="mt-3"><a href="{{ route('practice') }}" class="link-brand">Prefer to customize? Set up your own session →</a></div>
                    <div class="mt-4 d-flex flex-wrap gap-4 small text-slate-500">
                        <span><i class="bi bi-check-circle text-success"></i> No credit card required</span>
                        <span><i class="bi bi-check-circle text-success"></i> Free practice questions daily</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="sc-card rounded-3xl shadow-soft-lg p-4 mx-auto" style="max-width: 28rem;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-0 small fw-semibold text-slate-500">{{ auth()->check() ? 'Welcome back' : 'Your progress at a glance' }}</p>
                                <p class="mb-0 fs-5 fw-extrabold text-slate-900">{{ auth()->check() ? $preview['name'] : 'Track every test you take' }}</p>
                            </div>
                            <span class="avatar" style="width:2.75rem;height:2.75rem">
                                @auth {{ auth()->user()->initial() }} @else <i class="bi bi-stars"></i> @endauth
                            </span>
                        </div>
                        <div class="mt-4 d-flex justify-content-center position-relative">
                            @include('partials.chart', ['config' => ['type' => 'donut', 'values' => [$preview['accuracy'], 100 - $preview['accuracy'], 0]], 'height' => 140, 'width' => 140])
                            <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events:none">
                                <div class="fs-4 fw-extrabold text-slate-900 lh-1">{{ $preview['accuracy'] }}%</div>
                                <div class="small-xs text-slate-500">Score</div>
                            </div>
                        </div>
                        <div class="row g-2 mt-3">
                            <div class="col-6"><div class="mini-stat"><div class="v">{{ Ui::number($preview['questionsAttempted']) }}</div><div class="l">Questions Answered</div></div></div>
                            <div class="col-6"><div class="mini-stat"><div class="v">{{ $preview['averageScore'] }}%</div><div class="l">Avg. Score</div></div></div>
                            <div class="col-6"><div class="mini-stat"><div class="v">{{ $preview['testsCompleted'] }}</div><div class="l">Tests Completed</div></div></div>
                            <div class="col-6"><div class="mini-stat"><div class="v">{{ $preview['streak'] }}</div><div class="l">Day Streak</div></div></div>
                        </div>
                        @auth
                            <div class="mt-3 rounded-xl bg-slate-50 p-3">
                                <p class="mb-0 small-xs fw-semibold text-uppercase text-slate-400">Recent Activity</p>
                                <p class="mt-1 mb-0 small fw-medium text-slate-700">
                                    @if ($latestResult)
                                        Completed "{{ $latestResult->test_title }}" — scored {{ $latestResult->score }}%
                                    @else
                                        No tests yet — start a warm-up to see your progress here.
                                    @endif
                                </p>
                            </div>
                        @else
                            <a href="{{ route('register') }}" class="d-block mt-3 rounded-xl p-3 bg-brand-50">
                                <p class="mb-0 small-xs fw-semibold text-uppercase" style="color: var(--brand-500)">Example dashboard</p>
                                <p class="mt-1 mb-0 small fw-semibold" style="color: var(--brand-700)">Create a free account to start tracking your own progress →</p>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Search --}}
    <section class="mx-auto px-3 px-sm-4 pb-5 pt-2 text-center" style="max-width: 56rem;">
        <h2 class="fs-4 fw-bold text-slate-900">Search questions, subjects, exams or topics…</h2>
        <form action="{{ route('search') }}" method="GET" class="search-pill lg mt-4" data-no-loading data-live-search>
            <i class="bi bi-search"></i>
            <input type="text" name="q" placeholder="Search questions, subjects, exams or topics..." aria-label="Search" autocomplete="off">
            <button type="submit">Search</button>
        </form>
        <div class="mt-4 d-flex flex-wrap justify-content-center gap-2">
            @foreach ($examples as $term)
                <a href="{{ route('mcqs', \Illuminate\Support\Str::slug($term)) }}" class="chip">{{ $term }} MCQs</a>
            @endforeach
        </div>
    </section>

    {{-- Popular categories --}}
    <section class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        @include('partials.section-heading', [
            'eyebrow' => 'Browse by subject', 'title' => 'Popular Categories',
            'description' => 'Jump straight into the subjects that matter most for your target exam.',
        ])
        <div class="row g-3 mt-3 row-cols-2 row-cols-md-4">
            @foreach ($popularCategories as $category)
                <div class="col">@include('partials.category-card')</div>
            @endforeach
        </div>
        @if ($categories->count() > $popularCategories->count())
            <div class="text-center mt-4">
                <a href="{{ route('categories') }}" class="btn btn-outline btn-md">
                    View more categories ({{ $categories->count() - $popularCategories->count() }} more) <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </section>

    {{-- Popular exams --}}
    <section class="bg-white py-5">
        <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-2">
            @include('partials.section-heading', [
                'eyebrow' => 'Prepare by exam', 'title' => 'Popular Exams',
                'description' => 'Recruitment tests across government, banking, police, teaching, IT, engineering, medical and university admissions.',
                'action' => '<a href="' . route('exams') . '" class="link-brand">View all exams →</a>',
            ])
            <div class="row g-3 mt-3">
                @foreach ($exams as $exam)
                    <div class="col-12 col-sm-6 col-lg-3">@include('partials.exam-card')</div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured tests --}}
    <section class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        @include('partials.section-heading', [
            'eyebrow' => 'Start now', 'title' => 'Featured Practice Tests',
            'description' => 'Mock tests and practice papers built on the CSS, FPSC, PMS, NTS, SPSC and HEC HAT patterns.',
            'action' => '<a href="' . route('practice-tests') . '" class="link-brand">View all tests →</a>',
        ])
        <div class="row g-3 mt-3">
            @foreach ($featuredExams as $exam)
                <div class="col-12 col-sm-6 col-lg-4">@include('partials.featured-exam-card')</div>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section class="section-dark py-5">
        <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-3">
            @include('partials.section-heading', ['eyebrow' => 'Simple process', 'title' => 'How StudyCirclePak Works', 'center' => true])
            <div class="row g-4 mt-2">
                @foreach ($steps as $i => [$icon, $title, $desc])
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="step-card">
                            <span class="small-xs fw-bold" style="color: var(--brand-300)">STEP {{ $i + 1 }}</span>
                            <div class="mt-3"><span class="icon-tile"><i class="bi bi-{{ $icon }}"></i></span></div>
                            <h3 class="mt-3 mb-0 fs-6 fw-bold text-white">{{ $title }}</h3>
                            <p class="mt-2 mb-0 small lh-relaxed" style="color: var(--slate-300)">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why --}}
    <section class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5 my-2">
        @include('partials.section-heading', ['eyebrow' => 'Why StudyCirclePak', 'title' => 'Everything you need to prepare with confidence', 'center' => true])
        <div class="row g-4 mt-2">
            @foreach ($why as [$icon, $title, $desc])
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="sc-card p-lg h-100" style="padding: 1.5rem !important;">
                        <span class="icon-tile tone-brand"><i class="bi bi-{{ $icon }}"></i></span>
                        <h3 class="mt-3 mb-0 fs-6 fw-bold text-slate-900">{{ $title }}</h3>
                        <p class="mt-2 mb-0 small text-slate-500 lh-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Community CTA --}}
    <section class="container-wide mx-auto px-3 px-sm-4 px-lg-5 pb-5">
        <div class="cta-gradient d-flex flex-column align-items-center gap-4 text-center px-4 py-5">
            <i class="bi bi-award text-white" style="font-size: 2.5rem; opacity: .9"></i>
            <h2 class="mb-0 fs-3 fw-extrabold text-white" style="max-width: 36rem;">Built together by the StudyCirclePak community</h2>
            <p class="mb-0 small text-white lh-relaxed" style="max-width: 36rem; opacity: .8">
                Members like you contribute real exam questions from their own tests. Every submission is reviewed by our team before it goes live — help future test-takers while sharpening your own preparation.
            </p>
            <a href="{{ route('submit-question') }}" class="btn btn-white btn-lg fw-bold shadow-soft">Submit MCQs</a>
        </div>
    </section>

    {{-- Stats band --}}
    <section class="stats-band py-5">
        <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5">
            <div class="row g-4 text-center">
                @foreach ([
                    ['list-check', ($totalQuestions >= 1000 ? floor($totalQuestions / 1000) . 'k+' : $totalQuestions . '+'), 'Questions'],
                    ['clipboard-check', $totalTests . '+', 'Practice Tests'],
                    ['unlock', 'Free', 'To Practice'],
                    ['graph-up', $categories->count() . '+', 'Categories'],
                ] as [$icon, $value, $label])
                    <div class="col-6 col-sm-3 stat-counter d-flex flex-column align-items-center gap-2">
                        <span class="icon-tile"><i class="bi bi-{{ $icon }}"></i></span>
                        <span class="v">{{ $value }}</span>
                        <span class="l">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
