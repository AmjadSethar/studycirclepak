@extends('layouts.public')

@section('title', 'Access Denied')
@section('noindex', true)

@section('content')
<div class="mx-auto d-flex flex-column align-items-center justify-content-center text-center px-3" style="max-width: 32rem; min-height: 70vh;">
    <span class="icon-tile lg tone-rose"><i class="bi bi-shield-lock"></i></span>
    <h1 class="mt-4 fs-3 fw-extrabold text-slate-900">Access denied</h1>
    <p class="mt-1 small text-slate-500">{{ $exception->getMessage() ?: "You don't have permission to view this page." }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary btn-md mt-3">Back to Home</a>
</div>
@endsection
