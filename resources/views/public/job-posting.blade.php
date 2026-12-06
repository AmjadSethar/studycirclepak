@extends('layouts.public')

@php
    $open = $posting->isOpen();
    $summary = collect([
        $posting->posts ? number_format($posting->posts) . ' ' . ($posting->posts === 1 ? 'post' : 'posts') : null,
        $posting->pay_scale,
        $posting->location,
        $posting->last_date ? 'last date ' . $posting->last_date->format('d M Y') : null,
    ])->filter()->implode(', ');
    $facts = collect([
        ['building', 'Department', $posting->organization],
        ['clipboard-check', 'Testing agency', $posting->testing_agency],
        ['people', 'Number of posts', $posting->posts ? number_format($posting->posts) : null],
        ['cash-stack', 'Pay scale', $posting->pay_scale],
        ['mortarboard', 'Qualification', $posting->qualification],
        ['person-badge', 'Age limit', $posting->age_limit],
        ['geo-alt', 'Location', $posting->location],
        ['calendar-plus', 'Posted on', $posting->posted_on->format('d M Y')],
        ['calendar-event', 'Last date to apply', $posting->last_date?->format('d M Y')],
    ])->filter(fn ($f) => filled($f[2]));
@endphp

@section('title', "{$posting->title} — {$posting->organization} Jobs " . $posting->posted_on->format('Y'))
@section('description', Str::limit("{$posting->title} jobs at {$posting->organization}" . ($summary ? " ({$summary})" : '') . '. Eligibility, how to apply and free mock tests to prepare.', 158))

@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'JobPosting',
    'title' => $posting->title,
    'description' => nl2br(e($posting->description ?: "{$posting->title} at {$posting->organization}" . ($summary ? " ({$summary})" : '') . '.')),
    'datePosted' => $posting->posted_on->toDateString(),
    'validThrough' => $posting->last_date?->copy()->endOfDay()->toIso8601String(),
    'employmentType' => 'FULL_TIME',
    'hiringOrganization' => ['@type' => 'Organization', 'name' => $posting->organization],
    'jobLocation' => ['@type' => 'Place', 'address' => array_filter(['@type' => 'PostalAddress', 'addressLocality' => $posting->location, 'addressCountry' => 'PK'])],
    'totalJobOpenings' => $posting->posts,
    'educationRequirements' => $posting->qualification,
    'url' => $posting->url(),
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5" style="max-width: 896px;">
    @include('partials.breadcrumbs', ['crumbs' => array_values(array_filter([
        ['Home', route('home')],
        ['Jobs', route('jobs')],
        $posting->exam ? [$posting->exam->name, route('jobs.show', $posting->exam->slug)] : null,
        [$posting->title, null],
    ]))])

    <div class="d-flex align-items-start gap-3">
        <span class="icon-tile lg tone-brand flex-shrink-0"><i class="bi bi-briefcase"></i></span>
        <div class="min-w-0">
            <p class="mb-0 small-xs fw-bold text-uppercase text-accent">{{ $posting->organization }}</p>
            <h1 class="page-title fs-2">{{ $posting->title }}</h1>
            <div class="mt-2 d-flex flex-wrap gap-2">
                <span class="sc-badge {{ $open ? 'success' : 'neutral' }}">{{ $posting->deadlineLabel() }}</span>
                @if ($posting->exam)<a href="{{ route('jobs.show', $posting->exam->slug) }}" class="sc-badge brand text-decoration-none">{{ $posting->exam->name }}</a>@endif
            </div>
        </div>
    </div>

    @unless ($open)
        <div class="sc-card p-md mt-4 border-warning-subtle" role="status">
            <p class="mb-0 small fw-semibold text-slate-700"><i class="bi bi-exclamation-circle"></i> This job is closed{{ $posting->last_date && $posting->last_date->isPast() ? ' — the last date to apply was ' . $posting->last_date->format('d M Y') : '' }}. You can still prepare for similar tests below.</p>
        </div>
    @endunless

    <div class="sc-card p-lg mt-4">
        <div class="row g-3">
            @foreach ($facts as [$icon, $label, $value])
                <div class="col-12 col-sm-6">
                    <p class="mb-0 small-xs fw-semibold text-uppercase text-slate-400" style="letter-spacing:.03em"><i class="bi bi-{{ $icon }}"></i> {{ $label }}</p>
                    <p class="mb-0 fw-semibold text-slate-800">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        @if ($open && ($posting->apply_url || $posting->advertisement_url))
            <div class="mt-4 d-flex flex-wrap gap-2">
                @if ($posting->apply_url)
                    <a href="{{ $posting->apply_url }}" target="_blank" rel="nofollow noopener noreferrer" class="btn btn-primary btn-md"><i class="bi bi-box-arrow-up-right"></i> Apply online</a>
                @endif
                @if ($posting->advertisement_url)
                    <a href="{{ $posting->advertisement_url }}" target="_blank" rel="nofollow noopener noreferrer" class="btn btn-outline btn-md"><i class="bi bi-file-earmark-text"></i> View advertisement</a>
                @endif
            </div>
            <p class="mt-2 mb-0 small-xs text-slate-400">Links open the official website. Always confirm details from the official advertisement before applying.</p>
        @elseif (! $open && $posting->advertisement_url)
            <div class="mt-4"><a href="{{ $posting->advertisement_url }}" target="_blank" rel="nofollow noopener noreferrer" class="btn btn-outline btn-md"><i class="bi bi-file-earmark-text"></i> View original advertisement</a></div>
        @endif
    </div>

    @if ($posting->description)
        <div class="mt-4">
            <h2 class="fs-5 fw-bold text-slate-900">Details</h2>
            <div class="mt-2 text-slate-600 lh-relaxed" style="white-space: pre-line;">{{ $posting->description }}</div>
        </div>
    @endif

    <div class="sc-card p-lg mt-4 bg-brand-50 border-0">
        <h2 class="fs-6 fw-bold text-slate-900 mb-1">Prepare for this test</h2>
        <p class="mb-3 small text-slate-600">Practise past-paper style MCQs and timed mock tests before your test date.</p>
        <div class="d-flex flex-wrap gap-2">
            @if ($posting->exam)<a href="{{ route('jobs.show', $posting->exam->slug) }}" class="btn btn-primary btn-sm">{{ $posting->exam->name }} preparation</a>@endif
            <a href="{{ route('mock-tests') }}" class="btn btn-outline btn-sm">Mock tests</a>
            <a href="{{ route('mcqs') }}" class="btn btn-outline btn-sm">Practice MCQs</a>
        </div>
    </div>

    @if ($tests->isNotEmpty())
        <div class="mt-5">
            <h2 class="fs-5 fw-bold text-slate-900">Mock Tests for {{ $posting->exam->name }}</h2>
            <div class="row g-4 mt-1">
                @foreach ($tests as $test)<div class="col-12 col-sm-6">@include('partials.test-card')</div>@endforeach
            </div>
        </div>
    @endif

    @if ($related->isNotEmpty())
        <div class="mt-5">
            <h2 class="fs-5 fw-bold text-slate-900">More open jobs</h2>
            <div class="mt-3 d-flex flex-column gap-3">
                @foreach ($related as $posting)@include('partials.job-posting-card')@endforeach
            </div>
        </div>
    @endif
</div>
@endsection
