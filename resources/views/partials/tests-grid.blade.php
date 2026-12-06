{{-- Filter bar + grid of test cards. Needs $tests, $categories, $allowKindFilter. --}}
<form method="GET" class="filter-bar mt-4">
    <select name="category" class="form-select" data-autosubmit aria-label="Category">
        <option value="">All Categories</option>
        @foreach ($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
        @endforeach
    </select>
    <select name="difficulty" class="form-select" data-autosubmit aria-label="Difficulty" style="max-width: 180px">
        @foreach (['All', 'Easy', 'Medium', 'Hard', 'Mixed'] as $d)
            <option value="{{ $d === 'All' ? '' : $d }}" @selected(request('difficulty', '') === ($d === 'All' ? '' : $d))>{{ $d }}</option>
        @endforeach
    </select>
    @if ($allowKindFilter ?? false)
        <select name="kind" class="form-select" data-autosubmit aria-label="Type" style="max-width: 180px">
            <option value="">All Types</option>
            <option value="Practice" @selected(request('kind') === 'Practice')>Practice</option>
            <option value="Mock" @selected(request('kind') === 'Mock')>Mock</option>
        </select>
    @endif
    <noscript><button class="btn btn-primary btn-sm">Apply</button></noscript>
</form>

<div class="row g-4 mt-1">
    @forelse ($tests as $test)
        <div class="col-12 col-sm-6 col-lg-4">@include('partials.test-card', ['test' => $test])</div>
    @empty
        <div class="col-12">@include('partials.empty-state', ['icon' => 'clipboard', 'title' => 'No tests found', 'description' => 'Try a different category or difficulty.'])</div>
    @endforelse
</div>
