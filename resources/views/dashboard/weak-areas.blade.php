@extends('layouts.dashboard')

@section('page-title', 'Weak Areas')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Weak Areas</h1>
        <p class="page-sub">Subjects where focused practice will move the needle most.</p>
    </div>
    @if ($weakSubjects->isEmpty())
        @include('partials.empty-state', ['icon' => 'exclamation-triangle', 'title' => 'No weak areas right now', 'description' => 'Great work — keep taking tests to maintain this streak.'])
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($weakSubjects as $s)
                <div class="sc-card p-lg d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <p class="mb-0 small fw-bold text-slate-900">{{ $s['subject'] }}</p>
                        <p class="mb-0 small-xs text-slate-500">{{ $s['correct'] }} of {{ $s['total'] }} correct across recent tests</p>
                        <div class="sc-progress danger mt-3" style="max-width: 20rem;"><div style="width: {{ $s['accuracy'] }}%"></div></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-shrink-0">
                        <span class="fs-5 fw-extrabold text-danger">{{ $s['accuracy'] }}%</span>
                        <a href="{{ route('practice', ['subject' => $s['subject']]) }}" class="btn btn-primary btn-sm">Practice Now <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
