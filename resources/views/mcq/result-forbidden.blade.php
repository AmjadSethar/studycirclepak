@extends('layouts.public')

@section('title', 'Access denied')
@section('noindex', true)

@section('content')
<div class="mx-auto px-3 py-5 my-5 text-center" style="max-width: 36rem;">
    <h1 class="fs-5 fw-bold text-slate-900">Access denied</h1>
    <p class="mt-2 small text-slate-500">You don't have permission to view this result.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-md mt-3">Go to Dashboard</a>
</div>
@endsection
