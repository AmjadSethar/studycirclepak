@extends('layouts.public')

@section('title', 'Page Not Found')
@section('description', "The page you're looking for doesn't exist or has moved.")
@section('noindex', true)

@section('content')
<div class="mx-auto d-flex flex-column align-items-center justify-content-center text-center px-3" style="max-width: 32rem; min-height: 70vh;">
    <span class="icon-tile lg tone-brand"><i class="bi bi-mortarboard"></i></span>
    <h1 class="mt-4 display-5 fw-extrabold text-slate-900">404</h1>
    <p class="mt-1 mb-0 fw-semibold text-slate-700">Page not found</p>
    <p class="mt-1 small text-slate-500">The page you're looking for doesn't exist or has moved.</p>
    <a href="{{ route('home') }}" class="btn btn-primary btn-md mt-3">Back to Home</a>
</div>
@endsection
