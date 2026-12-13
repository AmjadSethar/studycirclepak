@extends('layouts.dashboard')

@section('page-title', 'Mock Tests')

@section('content')
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Exam simulation', 'title' => 'Mock Tests',
        'description' => 'Realistic, timed tests modeled closely on real recruitment exam papers.'])
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('dashboard.mock-tests') }}" class="chip {{ request('exam') ? '' : 'active' }}">All mocks</a>
        @foreach ($exams as $exam)
            <a href="{{ route('dashboard.mock-tests', ['exam' => $exam->slug]) }}" class="chip {{ request('exam') === $exam->slug ? 'active' : '' }}">{{ Str::before($exam->name, ' (') }} mocks</a>
        @endforeach
    </div>
    @include('partials.tests-grid', ['allowKindFilter' => false])
@endsection
