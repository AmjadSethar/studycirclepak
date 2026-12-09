@extends('layouts.public')

@php
    $pageTitle = $activeCategory ? "{$activeCategory->name} MCQs" : 'Browse MCQs';
    $pageDescription = $activeCategory
        ? $activeCategory->description
        : 'Search and filter thousands of MCQs across every category. Answer any question right here to see the explanation.';
    $subjectMap = $categories->mapWithKeys(fn ($c) => [$c->slug => $c->subjects->pluck('name')]);
@endphp

@section('title', $pageTitle . ($questions->currentPage() > 1 ? ' (Page ' . $questions->currentPage() . ')' : ''))
@section('description', $pageDescription)
@section('canonical', route('mcqs', $activeCategory?->slug) . ($questions->currentPage() > 1 ? '?page=' . $questions->currentPage() : ''))
{{-- Filtered/search result pages are thin duplicates of the clean category and topic pages. --}}
@if ($search !== '' || $difficulty !== 'All' || $subject !== '')
    @section('noindex', '1')
@endif

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Question Bank', 'title' => $pageTitle, 'description' => $pageDescription])

    <form method="GET" action="{{ route('mcqs', $activeCategory?->slug) }}" id="mcqFilters" data-no-loading>
        <div class="search-pill mt-4">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search MCQs by keyword or topic..." aria-label="Search MCQs">
            <button type="submit">Search</button>
        </div>

        <div class="filter-bar mt-3">
            <div class="small fw-semibold text-slate-500 text-nowrap"><i class="bi bi-funnel"></i> Filters</div>
            <select class="form-select" id="mcqCategory" aria-label="Category">
                <option value="">All Categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected($activeCategory?->id === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="subject" class="form-select" data-autosubmit aria-label="Subject"
                    data-subjects-for="#mcqCategory" data-subjects='@json($subjectMap)' data-current="{{ $subject }}">
                <option value="">All Subjects</option>
            </select>
            <select name="difficulty" class="form-select" data-autosubmit aria-label="Difficulty" style="max-width: 160px">
                @foreach (['All', 'Easy', 'Medium', 'Hard'] as $d)
                    <option value="{{ $d === 'All' ? '' : $d }}" @selected($difficulty === $d)>{{ $d }}</option>
                @endforeach
            </select>
        </div>
    </form>

    @if ($activeCategory && $activeCategory->subjects->isNotEmpty())
        <div class="mt-4">
            @if ($activeCategory->slug === 'current-affairs')
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach (\App\Models\Category::CURRENT_AFFAIRS_SECTIONS as $key => $sec)
                        <a href="{{ route('current-affairs', $key) }}" class="btn btn-outline btn-sm"><i class="bi bi-{{ $key === 'pakistan' ? 'flag' : 'globe2' }}"></i> {{ $sec['name'] }}</a>
                    @endforeach
                </div>
            @endif
            <p class="small fw-semibold text-slate-500 mb-2">{{ $activeCategory->name }} topics</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($activeCategory->subjects as $s)
                    <a href="{{ route('mcqs.topic', [$activeCategory->slug, $s->slug]) }}" class="sc-badge neutral text-decoration-none">{{ $s->name }}</a>
                @endforeach
            </div>
        </div>
    @elseif (! $activeCategory)
        <div class="mt-4">
            <p class="small fw-semibold text-slate-500 mb-2">Browse by category</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($categories as $c)
                    <a href="{{ route('mcqs', $c->slug) }}" class="sc-badge neutral text-decoration-none">{{ $c->name }}</a>
                @endforeach
            </div>
        </div>
    @endif

    <p class="mt-4 small text-slate-500">{{ Ui::number($questions->total()) }} questions found</p>

    <div class="d-flex flex-column gap-3">
        @forelse ($questions as $i => $question)
            @include('partials.question-item', ['question' => $question, 'index' => $questions->firstItem() + $i])
        @empty
            @include('partials.empty-state', [
                'icon' => 'funnel', 'title' => 'No questions match your filters',
                'description' => 'Try a different category, subject or search term.',
                'action' => '<a href="' . route('mcqs') . '" class="btn btn-outline btn-md">Reset filters</a>',
            ])
        @endforelse
    </div>

    <div class="mt-5">{{ $questions->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    // Changing category navigates to /mcqs/{slug}, keeping the search term and difficulty.
    $('#mcqCategory').on('change', function () {
        var slug = $(this).val();
        var params = new URLSearchParams();
        var q = $('#mcqFilters [name=q]').val(), d = $('#mcqFilters [name=difficulty]').val();
        if (q) params.set('q', q);
        if (d) params.set('difficulty', d);
        window.location.href = '{{ url('mcqs') }}' + (slug ? '/' + slug : '') + (params.toString() ? '?' + params : '');
    });
</script>
@endpush
