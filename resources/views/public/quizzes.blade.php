@extends('layouts.public')

@section('title', 'Subject Quizzes')
@section('description', 'Take a short, one-click quiz in General Knowledge, English, Mathematics, Computer Science, Pakistan Studies and more.')

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Subject Quizzes', 'title' => 'Take a Quiz by Subject',
        'description' => 'Pick a subject and jump straight into a short, mixed-difficulty quiz — no setup required.'])
    <div class="row g-3 mt-3 row-cols-2 row-cols-sm-3 row-cols-lg-4">
        @foreach ($categories as $category)
            <div class="col">
                <div class="sc-card sc-card-link p-md">
                    <span class="icon-tile {{ Ui::colorTone($category->color) }}"><i class="bi {{ Ui::icon($category->icon) }}"></i></span>
                    <h3 class="mt-3 mb-0 fs-6 fw-bold text-slate-900">{{ $category->name }} Quiz</h3>
                    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed line-clamp-2">{{ $category->description }}</p>
                    <div class="mt-3 small-xs fw-semibold text-slate-500"><i class="bi bi-list-check"></i> 15 Questions · Mixed Difficulty</div>
                    <a href="{{ route('practice.session', ['category' => $category->slug, 'difficulty' => 'Mixed', 'count' => 15]) }}" rel="nofollow"
                       class="btn btn-primary btn-md w-100 mt-auto" style="margin-top: 1.25rem !important;"><i class="bi bi-lightning-charge"></i> Start Quiz</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
