@extends('layouts.public')

@section('title', $title)
@section('description', $description)

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => $eyebrow, 'title' => $title, 'description' => $description])
    @include('partials.tests-grid')
</div>
@endsection
