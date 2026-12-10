@extends('layouts.public')

@section('title', $group ? "{$group->name} — Latest Jobs" : 'Latest Jobs & Exams in Pakistan')
@section('description', $group
    ? "Latest {$group->name} job advertisements with last dates, eligibility and links to apply — plus free mock tests to prepare."
    : 'Latest government and private job advertisements in Pakistan with last dates, eligibility and apply links — plus free mock tests for FPSC, PPSC, SPSC, NTS, police, banking and more.')
@if ($postings->currentPage() > 1)@section('noindex', '1')@endif

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Latest openings', 'title' => $group ? "{$group->name} Jobs" : 'Jobs & Exams',
        'description' => 'Latest job advertisements with last dates and apply links. Each job links to mock tests so you can start preparing right away.'])

    <div class="mt-4 d-flex flex-wrap gap-2">
        <a href="{{ route('jobs') }}" class="sc-badge {{ $group ? 'neutral' : 'brand' }} text-decoration-none">All jobs</a>
        @foreach ($exams as $exam)
            @if ($exam->openJobsCount() > 0)
                <a href="{{ route('jobs', ['group' => $exam->slug]) }}" class="sc-badge {{ $group?->id === $exam->id ? 'brand' : 'neutral' }} text-decoration-none">{{ $exam->name }} ({{ $exam->openJobsCount() }})</a>
            @endif
        @endforeach
    </div>

    <div class="mt-3 d-flex flex-column gap-3">
        @forelse ($postings as $posting)
            @include('partials.job-posting-card')
        @empty
            @include('partials.empty-state', ['icon' => 'briefcase', 'title' => 'No open jobs right now',
                'description' => 'New job advertisements are posted regularly. Meanwhile, start preparing with the exam groups below.'])
        @endforelse
    </div>
    @include('partials.pagination', ['paginator' => $postings])

    <div class="mt-5">
        @include('partials.section-heading', ['eyebrow' => 'Prepare by exam', 'title' => 'Exam Groups',
            'description' => 'Recruitment tests across government, banking, police, teaching, IT, engineering, medical and university admissions.'])
        <div class="row g-3 mt-2">
            @foreach ($exams as $exam)<div class="col-12 col-sm-6 col-lg-3">@include('partials.exam-card')</div>@endforeach
        </div>
    </div>
</div>
@endsection
