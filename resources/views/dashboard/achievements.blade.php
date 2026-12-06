@extends('layouts.dashboard')

@section('page-title', 'Achievements')

@php $earned = $badges->where('earned', true)->count(); @endphp

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Achievements</h1>
        <p class="page-sub">{{ $earned }} of {{ $badges->count() }} badges earned.</p>
    </div>

    <div class="row g-3">
        @foreach ([['stars', 'text-brand', Ui::number(auth()->user()->xp), 'Total XP'], ['fire', 'text-danger', auth()->user()->currentStreak(), 'Day Streak'], ['award', 'text-amber', $earned, 'Badges Earned']] as $i => [$icon, $color, $value, $label])
            <div class="{{ $i === 2 ? 'col-12' : 'col-6' }} col-sm-4">
                <div class="sc-card p-lg text-center h-100">
                    <i class="bi bi-{{ $icon }} fs-4 {{ $color }}"></i>
                    <p class="mt-1 mb-0 fs-3 fw-extrabold text-slate-900">{{ $value }}</p>
                    <p class="mb-0 small-xs fw-medium text-slate-500">{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-lg-4">
        @foreach ($badges as $badge)
            <div class="col">
                <div class="sc-card p-lg h-100 d-flex flex-column align-items-center gap-2 text-center badge-card {{ $badge->earned ? '' : 'locked' }}">
                    <span class="badge-medal"><i class="bi {{ Ui::icon($badge->icon) }}"></i></span>
                    <p class="mb-0 small fw-bold text-slate-900">{{ $badge->name }}</p>
                    <p class="mb-0 small-xs text-slate-500 lh-relaxed">{{ $badge->description }}</p>
                    @if ($badge->earned)<p class="mb-0 small-xxs fw-semibold text-success">Earned</p>@endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
