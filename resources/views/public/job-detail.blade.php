@extends('layouts.public')

@section('title', "{$exam->name} — {$exam->organization}")
@section('description', $exam->description)

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5" style="max-width: 896px;">
    <div class="d-flex align-items-start gap-3">
        <span class="icon-tile lg tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <div>
            <p class="mb-0 small-xs fw-bold text-uppercase text-accent">{{ $exam->organization }}</p>
            <h1 class="page-title fs-2">{{ $exam->name }}</h1>
        </div>
    </div>
    <p class="mt-3 text-slate-600 lh-relaxed max-w-2xl">{{ $exam->description }}</p>

    <div class="mt-3 d-flex flex-wrap gap-2">
        @foreach ($exam->category_tags as $tag)<span class="sc-badge brand">{{ $tag }}</span>@endforeach
        <span class="sc-badge {{ $exam->status === 'Open' ? 'success' : 'neutral' }}">{{ $exam->status }}</span>
    </div>

    @php
        $guide = match ($exam->slug) {
            'hat' => [route('hat'), 'bi-mortarboard', 'HAT preparation guide', 'HAT categories and section weights, syllabus, practice MCQs and tips for MS/MPhil and PhD admission.'],
            'nts' => [route('hat'), 'bi-mortarboard', 'Applying for MS/MPhil or PhD? Prepare for the HEC HAT', 'The HEC Aptitude Test follows the same verbal, analytical and quantitative format as the NTS GAT. See the HAT categories, mocks and practice MCQs.'],
            'gre' => [route('gre'), 'bi-globe-americas', 'GRE preparation guide', 'Test format, question types, scoring, timed Verbal and Quantitative mocks and GRE practice MCQs.'],
            'law-tests' => [route('law'), 'bi-hammer', 'LAT & Law-GAT preparation guide', 'Test patterns, law MCQs by subject, key statutes, legal maxims and landmark cases.'],
            default => null,
        };
    @endphp
    @if ($guide)
        <a href="{{ $guide[0] }}" class="sc-card p-md mt-4 d-flex align-items-center gap-3 text-decoration-none">
            <span class="icon-tile tone-brand flex-shrink-0"><i class="bi {{ $guide[1] }}"></i></span>
            <span class="min-w-0">
                <span class="d-block fw-bold text-slate-900">{{ $guide[2] }} →</span>
                <span class="d-block small text-slate-600">{{ $guide[3] }}</span>
            </span>
        </a>
    @endif

    @if ($exam->isUniversity())
        @php
            [$msTests, $bsTests] = $tests->partition(fn ($t) => str_contains($t->slug, '-ms-'));
            $bsTests = $bsTests->sortBy(fn ($t) => [$t->kind === 'Mock' ? 0 : 1, $t->title])->values();
        @endphp
        @foreach ([['BS / Undergraduate Admission Tests', $bsTests], ['MS Admission Tests', $msTests]] as [$heading, $group])
            @if ($group->isNotEmpty())
                <div class="mt-5">
                    <h2 class="fs-5 fw-bold text-slate-900">{{ $heading }}</h2>
                    <div class="row g-4 mt-1">
                        @foreach ($group as $test)<div class="col-12 col-sm-6">@include('partials.test-card')</div>@endforeach
                    </div>
                </div>
            @endif
        @endforeach

        @if ($universities->isNotEmpty())
            <div class="mt-5">
                <h2 class="fs-5 fw-bold text-slate-900">Other University Admission Tests</h2>
                <div class="row g-3 mt-1">
                    @foreach ($universities as $university)
                        <div class="col-12 col-sm-6">
                            <a href="{{ $university->url() }}" class="sc-card sc-card-link p-md h-100 d-flex align-items-center gap-3 text-decoration-none">
                                <span class="icon-tile tone-accent flex-shrink-0"><i class="bi {{ Ui::icon($university->icon) }}"></i></span>
                                <span class="min-w-0">
                                    <span class="d-block fw-bold text-slate-900">{{ $university->name }}</span>
                                    <span class="d-block small text-slate-500">{{ $university->tests_count }} {{ $university->tests_count === 1 ? 'test' : 'tests' }}</span>
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @else
    @if ($exam->hasJobs())
    <div class="sc-card p-lg mt-4">
        <div class="row g-4">
            <div class="col-6">
                <span class="icon-tile sm tone-brand"><i class="bi bi-briefcase"></i></span>
                <p class="mt-2 mb-0 fs-5 fw-extrabold text-slate-900">{{ $postings->count() }}</p>
                <p class="mb-0 small-xs fw-medium text-slate-500">Open Jobs</p>
            </div>
            <div class="col-6">
                <span class="icon-tile sm tone-accent"><i class="bi bi-people"></i></span>
                <p class="mt-2 mb-0 fs-5 fw-extrabold text-slate-900">{{ $exam->applicants }}</p>
                <p class="mb-0 small-xs fw-medium text-slate-500">Applicants</p>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="fs-5 fw-bold text-slate-900 mb-0">Latest {{ $exam->name }} Jobs</h2>
            @if ($postings->isNotEmpty())<a href="{{ route('jobs', ['group' => $exam->slug]) }}" class="link-brand small">All {{ $exam->name }} jobs →</a>@endif
        </div>
        <div class="mt-3 d-flex flex-column gap-3">
            @forelse ($postings as $posting)
                @include('partials.job-posting-card')
            @empty
                <p class="mb-0 small text-slate-500">No open job advertisements in this group right now. Check back soon, or start preparing with the mock tests below.</p>
            @endforelse
        </div>
    </div>
    @endif

    @if ($tests->isNotEmpty())
        <div class="mt-5">
            <h2 class="fs-5 fw-bold text-slate-900">Mock Tests for this exam</h2>
            <div class="row g-4 mt-1">
                @foreach ($tests as $test)<div class="col-12 col-sm-6">@include('partials.test-card')</div>@endforeach
            </div>
        </div>
    @endif
    @endif
</div>
@endsection
