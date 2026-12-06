@extends('auth.card')

@section('title', 'Reset Password')
@section('description', 'Reset your StudyCirclePak account password.')
@section('icon', 'key')
@section('heading', 'Reset your password')
@section('subheading', "We'll email you a link to reset it.")

@section('card')
@if (session()->has('resetSentTo'))
    <div class="d-flex flex-column align-items-center gap-2 py-3 text-center">
        <i class="bi bi-check-circle text-success fs-2"></i>
        <p class="mb-0 small fw-semibold text-slate-800">Check your inbox</p>
        <p class="mb-0 small text-slate-500">If an account exists for <strong>{{ session('resetSentTo') }}</strong>, a password reset link is on its way.</p>
        @if (session('devResetUrl'))
            <div class="mt-2 w-100 rounded-3 border p-3 text-start" style="border-color:#fde68a !important;background:#fffbeb">
                <p class="mb-0 small-xs fw-semibold" style="color:#92400e">Debug mode — showing the link because local dev usually has no mail server.</p>
                <a href="{{ session('devResetUrl') }}" class="d-block mt-1 small-xs fw-semibold text-brand text-truncate">Open your reset link →</a>
            </div>
        @endif
    </div>
@else
    <form method="POST" action="{{ route('password.email') }}" class="d-flex flex-column gap-3">
        @csrf
        <div>
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" id="email" name="email" type="email" placeholder="you@example.com" required value="{{ old('email') }}">
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Send Reset Link</button>
    </form>
@endif
@endsection

@section('footer')
    Remembered your password? <a href="{{ route('login') }}" class="fw-semibold text-brand">Log in</a>
@endsection
