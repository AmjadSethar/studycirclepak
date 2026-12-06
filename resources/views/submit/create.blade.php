@extends('layouts.public')

@section('title', 'Submit MCQs')
@section('description', 'Share a real exam question with the StudyCirclePak community.')
@section('noindex', true)

@php $subjectMap = $categories->mapWithKeys(fn ($c) => [$c->id => $c->subjects->pluck('name')]); @endphp

@section('content')
@if (session('submitted'))
    <div class="mx-auto px-3 py-5 my-4 text-center" style="max-width: 36rem;">
        <span class="icon-tile lg round tone-emerald mx-auto"><i class="bi bi-check-circle"></i></span>
        <h1 class="mt-4 fs-3 fw-extrabold text-slate-900">Thank you for contributing!</h1>
        <p class="mt-2 small text-slate-500 lh-relaxed">
            Your question has been submitted and will be reviewed by our team before appearing publicly. Approved questions earn you progress toward the "Community Contributor" badge.
        </p>
        <div class="mt-4 d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('submit-question') }}" class="btn btn-primary btn-md">Submit Another Question</a>
            <a href="{{ route('mcqs') }}" class="btn btn-outline btn-md">Browse MCQs</a>
        </div>
    </div>
@else
<div class="mx-auto px-3 px-sm-4 py-5" style="max-width: 42rem;">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Community', 'title' => 'Submit a Question',
        'description' => 'Share a real exam question with the StudyCirclePak community. Every submission is reviewed by our team before appearing publicly.'])

    @if (! $submissionsOpen)
        <div class="alert alert-warning small mt-4 mb-0">Question submissions are temporarily disabled. Please check back soon.</div>
    @else
    <form method="POST" action="{{ route('submit-question.store') }}" class="sc-card p-lg mt-4 d-flex flex-column gap-4">
        @csrf
        <div>
            <label class="form-label" for="question">Question</label>
            <textarea class="form-control" id="question" name="question" rows="3" required placeholder="e.g. Which is the largest planet in our solar system?">{{ old('question') }}</textarea>
        </div>
        <div class="row g-3">
            @foreach (['A', 'B', 'C', 'D'] as $key)
                <div class="col-sm-6">
                    <label class="form-label" for="option-{{ $key }}">Option {{ $key }}</label>
                    <input class="form-control" id="option-{{ $key }}" name="option_{{ strtolower($key) }}" required value="{{ old('option_' . strtolower($key)) }}">
                </div>
            @endforeach
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="correct">Correct Answer</label>
                <select class="form-select" id="correct" name="correct_answer" required>
                    @foreach (['A', 'B', 'C', 'D'] as $key)<option value="{{ $key }}" @selected(old('correct_answer', 'A') === $key)>Option {{ $key }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="difficulty">Difficulty</label>
                <select class="form-select" id="difficulty" name="difficulty" required>
                    @foreach (['Easy', 'Medium', 'Hard'] as $d)<option value="{{ $d }}" @selected(old('difficulty', 'Medium') === $d)>{{ $d }}</option>@endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="form-label" for="explanation">Explanation</label>
            <textarea class="form-control" id="explanation" name="explanation" rows="2" required placeholder="Briefly explain why the correct answer is right.">{{ old('explanation') }}</textarea>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="submitCategory">Category</label>
                <select class="form-select" id="submitCategory" name="category_id" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="submitSubject">Subject</label>
                <select class="form-select" id="submitSubject" name="subject" data-subjects-for="#submitCategory" data-subjects='@json($subjectMap)'
                        data-current="{{ old('subject') }}" data-placeholder="Select subject">
                    <option value="">Select subject</option>
                </select>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="source">Source / Exam</label>
                <input class="form-control" id="source" name="source" required placeholder="e.g. FPSC Past Paper" value="{{ old('source') }}">
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="year">Year</label>
                <input class="form-control" id="year" name="year" type="number" required min="1990" max="{{ date('Y') }}" value="{{ old('year', date('Y')) }}">
            </div>
        </div>
        <div class="d-flex align-items-start gap-2 rounded-xl bg-slate-50 p-3 small-xs text-slate-500">
            <i class="bi bi-clipboard text-slate-400"></i> Your question will be reviewed by our team before appearing publicly.
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Submit Question</button>
    </form>
    @endif
</div>
@endif
@endsection
