@extends('layouts.public')

@section('title', 'Leaderboard')
@section('description', 'See how you stack up against the StudyCirclePak community.')

@section('content')
<div class="mx-auto px-3 px-sm-4 py-5" style="max-width: 896px;">
    @include('partials.leaderboard-table')
</div>
@endsection
