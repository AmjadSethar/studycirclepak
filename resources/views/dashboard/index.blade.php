@extends('layouts.dashboard')

@section('page-title', 'Dashboard')

@php $trend = $recentTests->reverse()->values(); @endphp

@section('content')
<div class="stack-lg">
    <div>
        <h1 class="page-title">Welcome back, {{ auth()->user()->firstName() }}!</h1>
        <p class="page-sub">Here's how your preparation is going.</p>
    </div>

    <section>
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="card-title-sm">Practice by Subject</h2>
            <a href="{{ route('categories') }}" class="small-xs fw-semibold text-brand">All categories →</a>
        </div>
        <div class="row g-3 mt-1 row-cols-2 row-cols-sm-3 row-cols-lg-5">
            @foreach ($topCategories as $category)
                <div class="col">@include('partials.category-card')</div>
            @endforeach
        </div>
    </section>

    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-lg-5">
        @foreach ([
            ['list-check', 'tone-brand', 'Questions Attempted', Ui::number($stats['questionsAttempted'])],
            ['graph-up-arrow', 'tone-accent', 'Average Score', $stats['averageScore'] . '%'],
            ['bullseye', 'tone-emerald', 'Accuracy', $stats['accuracy'] . '%'],
            ['check-circle', 'tone-amber', 'Tests Completed', $stats['testsCompleted']],
            ['fire', 'tone-rose', 'Current Streak', auth()->user()->currentStreak() . ' days'],
        ] as [$icon, $tone, $label, $value])
            <div class="col">@include('partials.stat-tile', compact('icon', 'tone', 'label', 'value'))</div>
        @endforeach
    </div>

    @include('partials.insight-card')

    <section>
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="card-title-sm">Prepare by Exam</h2>
            <a href="{{ route('dashboard.mock-tests') }}" class="small-xs fw-semibold text-brand">All mock tests →</a>
        </div>
        <div class="row g-3 mt-1 row-cols-2 row-cols-md-4">
            @foreach ($examGroups as $exam)
                @php
                    $href = match ($exam->slug) {
                        'hat' => route('hat'),
                        'gre' => route('gre'),
                        'law-tests' => route('law'),
                        default => route('jobs.show', $exam->slug),
                    };
                @endphp
                <div class="col">
                    <a href="{{ $href }}" class="sc-card sc-card-link p-md d-flex flex-row align-items-center gap-3 h-100" title="{{ $exam->name }}">
                        <span class="icon-tile sm tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
                        <span class="min-w-0">
                            {{-- "CSS (Central Superior Services)" shows as "CSS"; the full name is the tooltip. --}}
                            <span class="d-block small fw-bold text-slate-900 hover-brand text-truncate">{{ Str::before($exam->name, ' (') }}</span>
                            <span class="d-block small-xs text-slate-500">{{ $exam->tests_count }} tests</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sc-card p-lg h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="card-title-sm">Performance Overview</h2>
                    <a href="{{ route('dashboard.performance') }}" class="small-xs fw-semibold text-brand">View details →</a>
                </div>
                @if ($trend->isNotEmpty())
                    <div class="mt-3">
                        @include('partials.chart', ['config' => ['type' => 'line', 'labels' => $trend->map(fn ($r) => $r->taken_at->format('M j')), 'values' => $trend->pluck('score'), 'unit' => '%', 'label' => 'Score']])
                    </div>
                @else
                    <p class="mt-4 mb-0 small text-slate-500">Complete a test to see your score trend here.</p>
                @endif
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">New Tests</h2>
                <div class="mt-3 d-flex flex-column gap-2">
                    @foreach ($recommendedTests as $test)
                        <a href="{{ route('tests.show', $test->slug) }}" class="test-link">
                            <div>
                                <p class="mb-0 small fw-semibold text-slate-800">{{ $test->title }}</p>
                                <p class="mb-0 small-xs text-slate-500">{{ $test->question_count }} questions · {{ $test->duration_minutes }} min</p>
                            </div>
                            <span class="sc-badge {{ Ui::difficultyTone($test->difficulty) }}">{{ $test->difficulty }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sc-card p-lg h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="card-title-sm">Recent Tests</h2>
                    <a href="{{ route('dashboard.history') }}" class="small-xs fw-semibold text-brand">View all →</a>
                </div>
                <div class="mt-3 divide-y">
                    @forelse ($recentTests as $result)
                        <a href="{{ route('results.show', $result) }}" class="list-row">
                            <div class="min-w-0">
                                <p class="mb-0 small fw-semibold text-slate-800 text-truncate">{{ $result->test_title }}</p>
                                <p class="mb-0 small-xs text-slate-500"><i class="bi bi-clock"></i> {{ Ui::date($result->taken_at) }}</p>
                            </div>
                            <span class="fw-extrabold {{ Ui::scoreClass($result->score) }}">{{ $result->score }}%</span>
                        </a>
                    @empty
                        <p class="mb-0 small text-slate-500">No tests yet — your results will appear here.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sc-card p-lg h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="card-title-sm">Weak Topics</h2>
                    <a href="{{ route('dashboard.weak-areas') }}" class="small-xs fw-semibold text-brand">View all →</a>
                </div>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    @forelse ($weakSubjects as $s)<span class="sc-badge danger">{{ $s }}</span>@empty<p class="mb-0 small text-slate-500">No weak areas detected yet.</p>@endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="sc-card p-lg">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="card-title-sm"><i class="bi bi-award text-amber"></i> Achievements</h2>
            <a href="{{ route('dashboard.achievements') }}" class="small-xs fw-semibold text-brand">View all →</a>
        </div>
        <div class="row g-3 mt-1">
            @foreach ($badges as $badge)
                <div class="col-6 col-sm-3">
                    <div class="mini-badge {{ $badge->earned ? '' : 'locked' }}">
                        <i class="bi bi-award fs-4 {{ $badge->earned ? 'text-amber' : 'text-slate-400' }}"></i>
                        <p class="mt-1 mb-0 small-xs fw-bold text-slate-800">{{ $badge->name }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
