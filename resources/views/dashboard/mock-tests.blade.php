@extends('layouts.dashboard')

@section('page-title', 'Mock Tests')

@section('content')
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Exam simulation', 'title' => 'Mock Tests',
        'description' => 'Realistic, timed tests modeled closely on real recruitment exam papers.'])
    @include('partials.tests-grid', ['allowKindFilter' => false])
@endsection
