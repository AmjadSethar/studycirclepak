@extends('layouts.public')

@section('title', $group ? "{$group->name} — Latest Jobs" : 'Latest Jobs in Pakistan')
@section('description', $group
    ? "Latest {$group->name} job advertisements with last dates, eligibility and links to apply — plus free mock tests to prepare."
    : 'Latest government and private job advertisements in Pakistan with last dates, eligibility and apply links — plus free mock tests for FPSC, PPSC, SPSC, NTS, police, banking and more.')
@if ($postings->currentPage() > 1)@section('noindex', '1')@endif

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Latest openings', 'title' => $group ? "{$group->name} Jobs" : 'Latest Jobs',
        'description' => 'Latest job advertisements with last dates and apply links. Each job links to mock tests so you can start preparing right away.'])
    <p class="mt-2 mb-0"><a href="{{ route('exams') }}" class="link-brand small">Preparing for CSS, PMS, NTS, HAT or an entry test? Browse exams →</a></p>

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
                'description' => 'New job advertisements are posted regularly. Meanwhile, start preparing for your exam.'])
        @endforelse
    </div>
    @include('partials.pagination', ['paginator' => $postings])

</div>
@endsection
