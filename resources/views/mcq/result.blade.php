@extends('layouts.public')

@section('title', "Your Score — {$result->test_title}")
@section('description', 'Your test results and performance breakdown.')
@section('noindex', true)

@php
    $strong = $result->strongAreas();
    $weak = $result->weakAreas();
    $weakSubject = $weak[0] ?? null;
    $breakdown = $result->subjectBreakdown;
@endphp

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5">
    <p class="mb-0 small fw-semibold text-slate-500">{{ $result->test_title }}</p>
    <h1 class="mt-1 fs-2 fw-extrabold tracking-tight text-slate-900">Your Score</h1>

    <div class="row g-4 mt-2">
        <div class="col-lg-4">
            <div class="sc-card p-lg h-100 d-flex flex-column align-items-center text-center">
                <div class="position-relative">
                    @include('partials.chart', ['config' => ['type' => 'donut', 'values' => [$result->correct, $result->incorrect, $result->skipped]], 'height' => 180, 'width' => 180])
                    <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events:none">
                        <div class="fs-2 fw-extrabold text-slate-900 lh-1">{{ $result->score }}%</div>
                        <div class="small-xs text-slate-500">Score</div>
                    </div>
                </div>
                <p class="mt-3 mb-0 fs-2 fw-extrabold text-slate-900">{{ $result->score }}%</p>
                <p class="mb-0 small text-slate-500">{{ $result->correct }} of {{ $result->total_questions }} correct</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row g-3 h-100">
                @foreach ([
                    ['check-circle', 'tone-emerald', 'Correct', $result->correct],
                    ['x-circle', 'tone-rose', 'Incorrect', $result->incorrect],
                    ['skip-forward', 'tone-slate', 'Skipped', $result->skipped],
                    ['bullseye', 'tone-brand', 'Accuracy', $result->accuracy . '%'],
                    ['clock', 'tone-accent', 'Time Taken', Ui::duration($result->time_taken_seconds)],
                    ['graph-up-arrow', 'tone-amber', 'Total Questions', $result->total_questions],
                ] as [$icon, $tone, $label, $value])
                    <div class="col-6 col-sm-4">@include('partials.stat-tile', compact('icon', 'tone', 'label', 'value'))</div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="sc-card p-lg mt-4">
        <h2 class="card-title-sm">Performance by Subject</h2>
        @if ($breakdown->isEmpty())
            <p class="mt-3 mb-0 small text-slate-500">No subject breakdown is available for this result.</p>
        @else
            <div class="mt-3">
                @include('partials.chart', ['config' => ['type' => 'hbar', 'labels' => $breakdown->pluck('subject'), 'values' => $breakdown->pluck('accuracy')], 'height' => max(180, $breakdown->count() * 56)])
            </div>
        @endif
    </div>

    <div class="row g-4 mt-1">
        <div class="col-sm-6">
            <div class="sc-card p-lg h-100">
                <h3 class="small fw-bold text-success"><i class="bi bi-check-circle"></i> Strong Areas</h3>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    @forelse ($strong as $area)<span class="sc-badge success">{{ $area }}</span>@empty<p class="mb-0 small text-slate-500">No standout strengths yet — keep practicing!</p>@endforelse
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sc-card p-lg h-100">
                <h3 class="small fw-bold text-danger"><i class="bi bi-x-circle"></i> Weak Areas</h3>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    @forelse ($weak as $area)<span class="sc-badge danger">{{ $area }}</span>@empty<p class="mb-0 small text-slate-500">Great job — no significant weak areas detected.</p>@endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="sc-card p-lg mt-4 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 text-center text-sm-start">
        <div>
            <h3 class="card-title-sm">Recommended Practice</h3>
            <p class="mt-1 mb-0 small text-slate-500">
                {{ $weakSubject ? "Focus your next session on \"{$weakSubject}\" to turn this into a strength." : 'Keep up the momentum with another mixed practice session.' }}
            </p>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2 flex-shrink-0">
            <a href="{{ $weakSubject ? route('practice', ['subject' => $weakSubject]) : route('practice') }}" class="btn btn-primary btn-md">Practice Weak Areas</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-outline btn-md">{{ auth()->check() ? 'Back to Dashboard' : 'Create an account to save progress' }}</a>
        </div>
    </div>
</div>
@endsection
