@extends('layouts.dashboard')

@section('page-title', 'Saved Questions')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Saved Questions</h1>
        <p class="page-sub">{{ $questions->count() }} question(s) bookmarked for later review.</p>
    </div>
    @if ($questions->isEmpty())
        @include('partials.empty-state', ['icon' => 'bookmark', 'title' => 'No saved questions yet', 'description' => 'Bookmark any question while practicing or browsing MCQs, and it will show up here.'])
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($questions as $i => $question)
                @include('partials.question-item', ['question' => $question, 'index' => $i + 1])
            @endforeach
        </div>
    @endif
</div>
@endsection
