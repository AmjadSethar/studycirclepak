@extends('layouts.public')

@section('title', 'Search')
@section('description', 'Search across StudyCirclePak questions, subjects, categories, exams and tests.')
@section('noindex', true)

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5">
    <h1 class="page-title">Search StudyCirclePak</h1>
    <p class="page-sub">Search across questions, subjects, categories, exams and tests.</p>

    <form method="GET" action="{{ route('search') }}" class="search-pill lg mt-4" data-no-loading data-live-search>
        <i class="bi bi-search"></i>
        <input type="text" name="q" value="{{ $query }}" placeholder="Search questions, subjects, exams or topics..." aria-label="Search" autocomplete="off">
        <button type="submit">Search</button>
    </form>

    @if ($query === '')
        <div class="mt-5">@include('partials.empty-state', ['icon' => 'search', 'title' => 'Start typing to search', 'description' => 'Try “Mathematics”, “Government Jobs” or a keyword from a question.'])</div>
    @elseif ($total === 0)
        <div class="mt-5">@include('partials.empty-state', ['icon' => 'search', 'title' => "No results for \"{$query}\"", 'description' => 'Try a different keyword or browse categories instead.'])</div>
    @else
        <div class="mt-5 d-flex flex-column gap-5">
            @if ($results['categories']->isNotEmpty())
                <div>
                    <h2 class="fs-6 fw-bold text-slate-900"><i class="bi bi-grid text-brand me-1"></i> Categories</h2>
                    <div class="row g-3 mt-1 row-cols-2 row-cols-sm-3">
                        @foreach ($results['categories'] as $category)<div class="col">@include('partials.category-card')</div>@endforeach
                    </div>
                </div>
            @endif
            @if ($results['exams']->isNotEmpty())
                <div>
                    <h2 class="fs-6 fw-bold text-slate-900"><i class="bi bi-bank text-brand me-1"></i> Exams</h2>
                    <div class="row g-3 mt-1">
                        @foreach ($results['exams'] as $exam)<div class="col-12 col-sm-6">@include('partials.exam-card')</div>@endforeach
                    </div>
                </div>
            @endif
            @if ($results['tests']->isNotEmpty())
                <div>
                    <h2 class="fs-6 fw-bold text-slate-900"><i class="bi bi-clipboard text-brand me-1"></i> Tests</h2>
                    <div class="row g-3 mt-1">
                        @foreach ($results['tests'] as $test)<div class="col-12 col-sm-6">@include('partials.test-card')</div>@endforeach
                    </div>
                </div>
            @endif
            @if ($results['questions']->isNotEmpty())
                <div>
                    <h2 class="fs-6 fw-bold text-slate-900"><i class="bi bi-book text-brand me-1"></i> Questions</h2>
                    <div class="d-flex flex-column gap-3 mt-3">
                        @foreach ($results['questions'] as $i => $question)
                            @include('partials.question-item', ['question' => $question, 'index' => $i + 1])
                        @endforeach
                    </div>
                    <a href="{{ route('mcqs', ['q' => $query]) }}" class="link-brand d-inline-block mt-3">View all question results →</a>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
