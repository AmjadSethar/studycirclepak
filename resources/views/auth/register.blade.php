@extends('auth.card', ['inlineErrors' => true])

@section('title', 'Create Your Account')
@section('description', 'Create a free StudyCirclePak account to save questions and track your preparation.')
@section('heading', 'Create your account')
@section('subheading', 'Create a free account to save questions and track your preparation.')

@section('card')
@if (! $registrationOpen)
    <div class="alert alert-warning small mb-0">New registrations are temporarily disabled. Please check back soon.</div>
@else
<form method="POST" action="{{ route('register') }}" class="d-flex flex-column gap-3">
    @csrf
    <div>
        <label class="form-label" for="name">Full name</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Ahmed Raza" required maxlength="100" value="{{ old('name') }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div>
        <label class="form-label" for="email">Email address</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" placeholder="you@example.com" required value="{{ old('email') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div>
        <label class="form-label" for="password">Password</label>
        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Create a password" required minlength="8" autocomplete="new-password" aria-describedby="passwordHelp">
        <p class="form-text small-xs text-slate-400 mb-0" id="passwordHelp">At least 8 characters, with letters and numbers.</p>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary btn-lg mt-1">Create Account</button>
    <p class="text-center small-xxs text-slate-400 mb-0 lh-relaxed">
        By registering, you agree to StudyCirclePak's <a href="{{ route('terms') }}" class="fw-semibold text-slate-500">Terms of Service</a>
        and <a href="{{ route('privacy') }}" class="fw-semibold text-slate-500">Privacy Policy</a>.
    </p>
</form>
@endif
@endsection

@section('footer')
    Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-brand">Log in</a>
@endsection
