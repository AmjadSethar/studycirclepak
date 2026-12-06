@extends('layouts.dashboard')

@section('page-title', 'Performance Analytics')

@php
    $trend = $history->reverse()->values();
    $breakdown = collect($subjectBreakdown);
@endphp

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Performance Analytics</h1>
        <p class="page-sub">A detailed look at how your preparation is trending.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="sc-card p-lg h-100 d-flex flex-column align-items-center justify-content-center text-center">
                <p class="mb-0 small-xs fw-semibold text-uppercase text-slate-400">Overall Accuracy</p>
                <p class="mt-2 mb-0 display-6 fw-extrabold text-brand">{{ $overallAccuracy }}%</p>
                <p class="mt-1 mb-0 small-xs text-slate-500">Across {{ $history->count() }} completed tests</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">Score Trend</h2>
                @if ($trend->isEmpty())
                    <p class="mt-3 mb-0 small text-slate-500">Complete a test to see your score trend here.</p>
                @else
                    <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'line', 'labels' => $trend->map(fn ($r) => $r->taken_at->format('M j')), 'values' => $trend->pluck('score'), 'unit' => '%', 'label' => 'Score']])</div>
                @endif
            </div>
        </div>
    </div>

    <div class="sc-card p-lg">
        <h2 class="card-title-sm">Accuracy by Subject</h2>
        @if ($breakdown->isEmpty())
            <p class="mt-3 mb-0 small text-slate-500">No subject data yet.</p>
        @else
            <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'hbar', 'labels' => $breakdown->pluck('subject'), 'values' => $breakdown->pluck('accuracy')], 'height' => max(200, $breakdown->count() * 44)])</div>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-sm-6">
            <div class="sc-card p-lg h-100">
                <h3 class="small fw-bold text-success">Strong Areas</h3>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    @forelse ($strongAreas as $a)<span class="sc-badge success">{{ $a }}</span>@empty<p class="mb-0 small text-slate-500">Keep practicing to build up standout strengths.</p>@endforelse
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sc-card p-lg h-100">
                <h3 class="small fw-bold text-danger">Weak Areas</h3>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    @forelse ($weakAreas as $a)<span class="sc-badge danger">{{ $a }}</span>@empty<p class="mb-0 small text-slate-500">No significant weak areas detected right now.</p>@endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
