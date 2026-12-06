@extends('layouts.dashboard')

@section('page-title', 'Profile')

@php $user = auth()->user(); @endphp

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Profile</h1>
        <p class="page-sub">Manage your public profile information.</p>
    </div>

    <div class="sc-card p-lg d-flex align-items-center gap-3">
        <span class="avatar lg">{{ $user->initial() }}</span>
        <div>
            <p class="mb-0 fs-5 fw-bold text-slate-900">{{ $user->name }}</p>
            <div class="mt-1 d-flex flex-wrap align-items-center gap-2">
                <span class="sc-badge {{ $user->membership === 'Pro' ? 'accent' : 'neutral' }}">{{ $user->membership }} Member</span>
                <span class="small-xs text-slate-400">Joined {{ Ui::date($user->joined_at) }}</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('dashboard.profile.update') }}" class="sc-card p-lg d-flex flex-column gap-3">
        @csrf @method('PUT')
        <h2 class="small fw-bold text-slate-800 mb-0">Basic Information</h2>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control" id="name" name="name" required maxlength="100" value="{{ old('name', $user->name) }}">
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" required value="{{ old('email', $user->email) }}">
            </div>
        </div>
        <div style="max-width: 24rem;">
            <label class="form-label" for="current_password">Current password <span class="small-xs text-slate-400 fw-normal">(only needed to change your email)</span></label>
            <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" type="password" autocomplete="current-password">
            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div><button type="submit" class="btn btn-primary btn-md">Save Changes</button></div>
    </form>

    <div class="sc-card p-lg">
        <h2 class="small fw-bold text-slate-800">Preparation Stats</h2>
        <div class="row g-3 mt-1">
            @foreach ([['Questions', Ui::number($stats['questionsAttempted'])], ['Avg. Score', $stats['averageScore'] . '%'], ['Accuracy', $stats['accuracy'] . '%'], ['Tests', $stats['testsCompleted']]] as [$label, $value])
                <div class="col-6 col-sm-3"><div class="mini-stat text-center p-3"><div class="v">{{ $value }}</div><div class="l small-xs">{{ $label }}</div></div></div>
            @endforeach
        </div>
    </div>
</div>
@endsection
