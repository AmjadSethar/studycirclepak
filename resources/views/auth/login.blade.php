@extends('auth.card', ['inlineErrors' => true])

@section('title', 'Log In')
@section('description', 'Log in to your StudyCirclePak account to continue your preparation.')
@section('heading', 'Welcome back')
@section('subheading', 'Log in to continue your preparation.')

@section('card')
<form method="POST" action="{{ route('login') }}" class="d-flex flex-column gap-3">
    @csrf
    @error('email')<div class="alert alert-danger small py-2 mb-0">{{ $message }}</div>@enderror
    <div>
        <label class="form-label" for="email">Email address</label>
        <input class="form-control" id="email" name="email" type="email" placeholder="you@example.com" required autofocus value="{{ old('email') }}">
    </div>
    <div>
        <label class="form-label" for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password" placeholder="••••••••" required>
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label small text-slate-600" for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" class="small-xs fw-semibold text-brand">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-primary btn-lg mt-1">Log In</button>
</form>
@endsection

@section('footer')
    Don't have an account? <a href="{{ route('register') }}" class="fw-semibold text-brand">Register for free</a>
@endsection
