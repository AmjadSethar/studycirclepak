@extends('layouts.dashboard')

@section('page-title', 'My Practice')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">My Practice</h1>
            <p class="page-sub">Jump into a quick 20-question session, or build a custom one.</p>
        </div>
        <a href="{{ route('practice') }}" class="btn btn-outline btn-md shadow-soft"><i class="bi bi-sliders"></i> Custom Setup</a>
    </div>
    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-lg-5">
        @foreach ($categories as $category)
            <div class="col">
                <a href="{{ route('practice.session', ['category' => $category->slug, 'difficulty' => 'Mixed', 'count' => 20]) }}" class="sc-card sc-card-link p-md">
                    <span class="icon-tile {{ Ui::colorTone($category->color) }}"><i class="bi {{ Ui::icon($category->icon) }}"></i></span>
                    <h3 class="mt-3 mb-0 small fw-bold text-slate-900">{{ $category->name }}</h3>
                    <span class="mt-2 small-xs fw-semibold text-brand">Start Practicing <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
