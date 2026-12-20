@extends('layouts.public')

{{-- Numbers-only variants of another question: kept on the site, kept out of Google (App\Support\TemplateCopies). --}}
@if ($question->is_template_copy)@section('noindex', '1')@endif

@php
    $oneLine = trim(preg_replace('/\s+/', ' ', $question->text));
    $short = \Illuminate\Support\Str::limit($oneLine, 65);
    $answerText = $question->correctOptionText();
    $title = $sharedStem
        ? \Illuminate\Support\Str::limit($oneLine, 50) . ' (' . \Illuminate\Support\Str::limit(implode(', ', $question->options()), 60) . ") — {$question->subject} MCQ"
        : "{$short} — {$question->subject} MCQ";
    $description = \Illuminate\Support\Str::limit(
        "{$oneLine} Options: " . collect($question->options())->map(fn ($t, $k) => "($k) $t")->implode(', ')
        . ". Correct answer: ({$question->correct_answer}) {$answerText}.", 300);
    $topicUrl = $topic ? route('mcqs.topic', [$question->category->slug, $topic->slug]) : route('mcqs', $question->category->slug);
    $topicUrlWithPage = $topic && $topicPage > 1 ? $topicUrl . '?page=' . $topicPage : $topicUrl;
    $saved = isset($bookmarkIds[$question->id]);
@endphp

@section('title', $title)
@section('description', $description)
@section('canonical', $question->url())

@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Quiz',
    'name' => "{$question->subject} MCQ",
    'about' => ['@type' => 'Thing', 'name' => $question->subject],
    'educationalLevel' => $question->difficulty,
    'inLanguage' => 'en',
    'hasPart' => [[
        '@type' => 'Question',
        'eduQuestionType' => 'Multiple choice',
        'learningResourceType' => 'Practice problem',
        'name' => $short,
        'text' => $oneLine,
        'acceptedAnswer' => array_filter([
            '@type' => 'Answer',
            'position' => array_search($question->correct_answer, \App\Models\Question::OPTION_KEYS, true),
            'text' => $answerText,
            'comment' => $question->explanation ? ['@type' => 'Comment', 'text' => $question->explanation] : null,
        ], fn ($v) => $v !== null),
        'suggestedAnswer' => collect($question->options())->except($question->correct_answer)->map(fn ($t, $k) => [
            '@type' => 'Answer', 'position' => array_search($k, \App\Models\Question::OPTION_KEYS, true), 'text' => $t,
        ])->values()->all(),
    ]],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<div class="container-narrow mx-auto px-3 px-sm-4 py-5">
    @include('partials.breadcrumbs', ['crumbs' => [
        ['Home', route('home')], ['MCQs', route('mcqs')], [$question->category->name, route('mcqs', $question->category->slug)],
        [$question->subject, $topicUrlWithPage], ['Question', null],
    ]])

    <article class="sc-card p-md q-item open" data-correct="{{ $question->correct_answer }}">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <a href="{{ route('mcqs', $question->category->slug) }}" class="sc-badge brand text-decoration-none">{{ $question->category->name }}</a>
            <a href="{{ $topicUrlWithPage }}" class="sc-badge neutral text-decoration-none">{{ $question->subject }}</a>
            <span class="sc-badge {{ Ui::difficultyTone($question->difficulty) }}">{{ $question->difficulty }}</span>
        </div>

        <h1 class="q-text fs-5 mb-4">{{ $question->text }}</h1>

        <div class="option-grid two">
            @foreach ($question->options() as $key => $text)
                <button type="button" class="option-btn" data-key="{{ $key }}"><span class="key">{{ $key }}</span><span class="flex-grow-1">{{ $text }}</span></button>
            @endforeach
        </div>
        <div class="explanation d-none">
            <div class="verdict"></div>
        </div>

        <details class="mt-4">
            <summary class="fw-semibold text-brand" style="cursor: pointer">Show answer and explanation</summary>
            <div class="mt-3 p-3 rounded-3 bg-slate-50 border border-slate-100">
                <p class="mb-2"><span class="fw-semibold text-slate-800">Correct answer:</span> ({{ $question->correct_answer }}) {{ $answerText }}</p>
                @if ($question->explanation)
                    <p class="mb-0 text-slate-600 lh-relaxed"><i class="bi bi-lightbulb text-amber"></i> {{ $question->explanation }}</p>
                @endif
            </div>
        </details>

        <div class="q-actions mt-4">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="q-action {{ $saved ? 'on' : '' }}" data-bookmark="{{ $question->id }}">
                    <i class="bi {{ $saved ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i> <span class="label">{{ $saved ? 'Saved' : 'Save' }}</span>
                </button>
                <button type="button" class="q-action" data-report="{{ $question->id }}"><i class="bi bi-flag"></i> Report</button>
            </div>
            <a href="{{ route('practice', ['category' => $question->category->slug, 'subject' => $question->subject]) }}" class="small-xs fw-semibold text-brand">Practice {{ $question->subject }} →</a>
        </div>
    </article>

    <div class="d-flex justify-content-between gap-3 mt-4">
        @if ($previous)
            <a href="{{ $previous->url() }}" class="btn btn-outline btn-md"><i class="bi bi-arrow-left"></i> Previous</a>
        @else <span></span> @endif
        @if ($next)
            <a href="{{ $next->url() }}" class="btn btn-primary btn-md">Next question <i class="bi bi-arrow-right"></i></a>
        @endif
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-5">
            <h2 class="h6 fw-bold text-slate-800 mb-3">More {{ $question->subject }} MCQs</h2>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-3">
                @foreach ($related as $r)
                    <li><a href="{{ $r->url() }}" class="text-slate-700">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $r->text), 110) }}</a></li>
                @endforeach
            </ul>
            <a href="{{ $topicUrl }}" class="small fw-semibold text-brand">See all {{ $question->subject }} MCQs →</a>
        </section>
    @endif
</div>
@endsection
