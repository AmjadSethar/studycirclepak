@extends('layouts.dashboard')

@section('page-title', 'Continue Learning')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Continue Learning</h1>
        <p class="page-sub">Pick up right where you left off.</p>
    </div>
    @include('partials.insight-card')
    <div class="sc-card p-lg">
        <h2 class="card-title-sm">Recommended Next Steps</h2>
        <div class="row g-4 mt-1">
            @foreach ($recommendedTests as $test)
                <div class="col-12 col-sm-6 col-lg-4">@include('partials.test-card')</div>
            @endforeach
        </div>
    </div>
</div>
@endsection
