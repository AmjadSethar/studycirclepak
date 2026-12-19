@extends('layouts.public')

@section('title', 'Exams in Pakistan: CSS, PMS, FPSC, NTS, HAT, GRE & Entry Tests')
@section('description', 'Prepare for CSS, PMS, FPSC, PPSC, SPSC, NTS, HAT, GRE, law and university entry tests: exam guides, practice tests and free mock tests.')

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Prepare by exam', 'title' => 'Exams',
        'description' => 'Pick your exam to see its guide, practice tests and full-length mock tests. Looking for job adverts? See the latest jobs.'])
    <p class="mt-2 mb-0"><a href="{{ route('jobs') }}" class="link-brand small">Latest jobs in Pakistan →</a></p>

    @foreach ($groups as [$heading, $intro, $exams])
        @if ($exams->isNotEmpty())
            <div class="mt-5">
                <h2 class="fs-5 fw-bold text-slate-900 mb-1">{{ $heading }}</h2>
                <p class="mb-0 small text-slate-500">{{ $intro }}</p>
                <div class="row g-3 mt-1">
                    @foreach ($exams as $exam)<div class="col-12 col-sm-6 col-lg-3">@include('partials.exam-card')</div>@endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>
@endsection
