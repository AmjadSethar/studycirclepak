@extends('layouts.public')

@php
    $page = $questions->currentPage();
    $total = $questions->total();
    $pageSuffix = $page > 1 ? " (Page {$page})" : '';
    $title = "{$config['name']} MCQs{$pageSuffix}";
    $description = "{$total} {$config['name']} MCQs with answers and explanations for CSS, PMS, FPSC, PPSC, SPSC and NTS. " . $config['intro'];
    $canonical = route('current-affairs', $section) . ($page > 1 ? '?page=' . $page : '');
@endphp

@section('title', $title)
@section('description', $description)
@section('canonical', $canonical)

@push('head')
    @if ($questions->previousPageUrl())<link rel="prev" href="{{ $questions->previousPageUrl() }}">@endif
    @if ($questions->nextPageUrl())<link rel="next" href="{{ $questions->nextPageUrl() }}">@endif
@endpush

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5">
    @include('partials.breadcrumbs', ['crumbs' => [
        ['Home', route('home')], ['MCQs', route('mcqs')], [$category->name, route('mcqs', $category->slug)], [$config['name'], null],
    ]])

    @include('partials.section-heading', [
        'h1' => true, 'eyebrow' => $category->name,
        'title' => "{$config['name']} MCQs" . $pageSuffix,
        'description' => "{$total} questions with answers and explanations. {$config['intro']}",
    ])

    <div class="d-flex flex-wrap gap-2 mt-3">
        @foreach ($other as $key => $sec)
            <a href="{{ route('current-affairs', $key) }}" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left-right"></i> {{ $sec['name'] }}</a>
        @endforeach
    </div>

    @if ($page === 1)
        <section class="mt-4">
            <h2 class="h6 fw-bold text-slate-800 mb-3">Topics</h2>
            <div class="row g-3">
                @foreach ($topics as $t)
                    <div class="col-sm-6">
                        <div class="sc-card p-md h-100 d-flex flex-column">
                            <a href="{{ route('mcqs.topic', [$category->slug, $t->slug]) }}" class="fw-semibold text-slate-900 text-decoration-none">{{ $t->name }} MCQs</a>
                            <span class="small-xs text-slate-500 mt-1">{{ number_format($t->total) }} questions</span>
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <a href="{{ route('mcqs.topic', [$category->slug, $t->slug]) }}" class="btn btn-outline btn-sm">View MCQs</a>
                                <a href="{{ route('practice', ['category' => $category->slug, 'subject' => $t->name]) }}" class="btn btn-primary btn-sm"><i class="bi bi-play-fill"></i> Practice</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <h2 class="h6 fw-bold text-slate-800 mt-5 mb-3">Latest {{ $config['name'] }} MCQs</h2>
    <div class="d-flex flex-column gap-3">
        @foreach ($questions as $i => $question)
            @include('partials.question-item', ['question' => $question, 'index' => $questions->firstItem() + $i])
        @endforeach
    </div>

    <div class="mt-5">{{ $questions->links() }}</div>
</div>
@endsection
