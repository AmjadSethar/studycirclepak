@extends('layouts.public')

@php
    $page = $questions->currentPage();
    $total = $questions->total();
    $pageSuffix = $page > 1 ? " (Page {$page})" : '';
    $title = "{$topic->name} MCQs with Answers ({$category->name}){$pageSuffix}";
    $description = "Practice {$total} {$topic->name} MCQs from {$category->name} with correct answers and explanations. "
        . 'Useful for FPSC, PPSC, SPSC, NTS, CSS and other competitive exams in Pakistan.' . ($page > 1 ? " Page {$page}." : '');
    $canonical = route('mcqs.topic', [$category->slug, $topic->slug]) . ($page > 1 ? '?page=' . $page : '');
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
        ['Home', route('home')], ['MCQs', route('mcqs')], [$category->name, route('mcqs', $category->slug)], [$topic->name, null],
    ]])

    @include('partials.section-heading', [
        'h1' => true, 'eyebrow' => $category->name,
        'title' => "{$topic->name} MCQs" . $pageSuffix,
        'description' => "{$total} {$topic->name} multiple-choice questions with answers and explanations. Tap an option to check your answer, or open any question on its own page.",
        'action' => '<a href="' . e(route('practice', ['category' => $category->slug, 'subject' => $topic->name])) . '" class="btn btn-primary btn-md"><i class="bi bi-play-fill"></i> Practice this topic</a>',
    ])

    <div class="d-flex flex-column gap-3 mt-4">
        @foreach ($questions as $i => $question)
            @include('partials.question-item', ['question' => $question, 'index' => $questions->firstItem() + $i])
        @endforeach
    </div>

    <div class="mt-5">{{ $questions->links() }}</div>

    @if ($siblings->isNotEmpty())
        <section class="mt-5">
            <h2 class="h6 fw-bold text-slate-800 mb-3">More {{ $category->name }} topics</h2>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($siblings as $s)
                    <a href="{{ route('mcqs.topic', [$category->slug, $s->slug]) }}" class="sc-badge neutral text-decoration-none">{{ $s->name }}</a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
