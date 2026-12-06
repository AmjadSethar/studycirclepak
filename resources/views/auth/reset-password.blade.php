@extends('auth.card')

@section('title', 'Reset Password')
@section('description', 'Choose a new StudyCirclePak account password.')
@section('icon', 'key')
@section('heading', 'Choose a new password')

@section('card')
@if (session('resetDone'))
    <div class="d-flex flex-column align-items-center gap-2 py-3 text-center">
        <i class="bi bi-check-circle text-success fs-2"></i>
        <p class="mb-0 small fw-semibold text-slate-800">Password updated</p>
        <a href="{{ route('login') }}" class="btn btn-primary btn-md mt-2">Go to Log In</a>
    </div>
@elseif ($token === '' && ! old('token'))
    <p class="text-center small text-slate-500 mb-0">
        This reset link is missing its token. Request a new one from the <a href="{{ route('password.request') }}" class="fw-semibold text-brand">forgot password</a> page.
    </p>
@else
    <form method="POST" action="{{ route('password.update') }}" class="d-flex flex-column gap-3">
        @csrf
        <input type="hidden" name="token" value="{{ old('token', $token) }}">
        <div>
            <label class="form-label" for="password">New password</label>
            <input class="form-control" id="password" name="password" type="password" placeholder="Create a new password" required minlength="8" autocomplete="new-password" aria-describedby="passwordHelp">
        <p class="form-text small-xs text-slate-400 mb-0" id="passwordHelp">At least 8 characters, with letters and numbers.</p>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Reset Password</button>
    </form>
@endif
@endsection
