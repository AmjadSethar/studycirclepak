@extends('layouts.dashboard')

@section('page-title', $title)

@section('content')
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => $eyebrow, 'title' => $title, 'description' => $description])
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route($route) }}" class="chip {{ request('exam') ? '' : 'active' }}">All {{ $noun === 'mocks' ? 'mocks' : 'practice tests' }}</a>
        @foreach ($exams as $exam)
            <a href="{{ route($route, ['exam' => $exam->slug]) }}" class="chip {{ request('exam') === $exam->slug ? 'active' : '' }}">{{ Str::before($exam->name, ' (') }} {{ $noun }}</a>
        @endforeach
    </div>
    @include('partials.tests-grid', ['allowKindFilter' => false])
@endsection
