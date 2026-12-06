@extends('layouts.public')

@section('title', 'Browse Categories')
@section('description', 'Every subject StudyCirclePak covers, from general knowledge to analytical reasoning — pick one to start practicing.')

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'All Subjects', 'title' => 'Browse Categories',
        'description' => 'Every subject StudyCirclePak covers, from general knowledge to analytical reasoning — pick one to start practicing.'])
    <div class="row g-3 mt-3 row-cols-2 row-cols-sm-3 row-cols-lg-4">
        @foreach ($categories as $category)<div class="col">@include('partials.category-card')</div>@endforeach
    </div>
</div>
@endsection
