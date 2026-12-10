@extends('layouts.public')

@section('title', $test->title)
@section('description', $test->description)

@section('content')
<div class="container-narrow mx-auto px-3 px-sm-4 py-5">
    <div class="d-flex flex-wrap gap-2">
        <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }}">{{ $test->kind === 'Mock' ? 'Mock Test' : 'Practice Test' }}</span>
        <span class="sc-badge {{ Ui::difficultyTone($test->difficulty) }}">{{ $test->difficulty }}</span>
    </div>
    <h1 class="mt-3 fs-2 fw-extrabold tracking-tight text-slate-900">{{ $test->title }}</h1>
    <p class="mt-2 text-slate-600 lh-relaxed max-w-xl">{{ $test->description }}</p>

    <div class="sc-card p-lg mt-4">
        <div class="row g-4">
            @foreach ([['list-check', 'Questions', $test->question_count], ['clock', 'Duration', $test->duration_minutes . ' min'], ['people', 'Attempts', Ui::number($test->attempts)], ['star', 'Rating', number_format($test->rating, 1)]] as [$icon, $label, $value])
                <div class="col-6 col-sm-3">
                    <span class="icon-tile sm tone-brand"><i class="bi bi-{{ $icon }}"></i></span>
                    <p class="mt-2 mb-0 fs-5 fw-extrabold text-slate-900">{{ $value }}</p>
                    <p class="mb-0 small-xs fw-medium text-slate-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        @if ($test->isMixed())
            <div class="mt-4">
                <p class="mb-2 small fw-semibold text-slate-700"><i class="bi bi-layers text-brand"></i> Sections, in paper order</p>
                <div class="d-flex flex-column gap-2">
                    @foreach ($test->sections() as $section)
                        <div class="d-flex align-items-center justify-content-between gap-3 rounded-3 border border-slate-100 px-3 py-2">
                            <span class="d-flex align-items-center gap-2 small fw-medium text-slate-800">
                                <span class="icon-tile sm {{ Ui::colorTone($section['category']->color) }}"><i class="bi {{ Ui::icon($section['category']->icon) }}"></i></span>
                                {{ $section['category']->name }}
                            </span>
                            <span class="small text-slate-500 text-nowrap">{{ $section['count'] }} {{ Str::plural('question', $section['count']) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <h2 class="mt-4 mb-3 fs-6 fw-bold text-slate-900">How would you like to begin?</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="test-choice h-100 d-flex flex-column">
                    <p class="mb-0 fw-bold text-slate-900"><i class="bi bi-lightbulb text-brand me-1"></i> Practice MCQs first</p>
                    <ul class="mt-2 mb-3 small text-slate-500 ps-4">
                        <li>No timer, so take as long as you like.</li>
                        <li>See the correct answer and explanation after each question.</li>
                        <li>Questions come from the same subjects as this test.</li>
                    </ul>
                    <p class="mt-auto mb-2 small-xs fw-semibold text-slate-500 text-uppercase">Number of questions</p>
                    <div class="d-flex gap-2">
                        @foreach (\App\Http\Controllers\PracticeController::TEST_PRACTICE_SIZES as $size)
                            @if ($size <= $test->question_count || $loop->first)
                                <a href="{{ route('tests.practice', [$test->slug, 'count' => $size]) }}" class="btn btn-outline btn-md flex-fill">{{ min($size, $test->question_count) }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="test-choice is-test h-100 d-flex flex-column">
                    <p class="mb-0 fw-bold text-slate-900"><i class="bi bi-stopwatch text-accent me-1"></i> Take the timed test</p>
                    <ul class="mt-2 mb-3 small text-slate-500 ps-4">
                        <li>The timer starts when you click "Start Test" and cannot be paused.</li>
                        <li>You can mark questions for review before submitting.</li>
                        <li>Your score and explanations are shown after you submit.</li>
                    </ul>
                    <a href="{{ route('tests.take', $test->slug) }}" class="btn btn-primary btn-lg w-100 mt-auto">Start Test ({{ $test->duration_minutes }} min)</a>
                </div>
            </div>
        </div>

        @if ($test->isMixed())
            <div class="mt-4">
                <p class="mb-2 small fw-semibold text-slate-700">Or practise one section at a time</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($test->sections() as $section)
                        <a href="{{ route('practice.session', ['category' => $section['category']->slug, 'count' => 20]) }}" class="chip">{{ $section['category']->name }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
