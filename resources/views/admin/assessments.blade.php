@extends('layouts.admin')

@section('page-title', 'Assessments')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Assessments</h1>
            <p class="page-sub">{{ $tests->count() }} practice sets and mock tests {{ $kind === 'All' ? 'configured' : 'shown' }}.</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" data-no-loading>
                <select name="kind" class="form-select" data-autosubmit aria-label="Filter by type" style="min-height: 2.25rem; max-width: 160px;">
                    <option value="">All Types</option>
                    <option value="Practice" @selected($kind === 'Practice')>Practice</option>
                    <option value="Mock" @selected($kind === 'Mock')>Mock</option>
                </select>
            </form>
            <button type="button" class="btn btn-primary btn-sm" data-modal-create="#testModal" @disabled($categories->isEmpty())><i class="bi bi-plus-lg"></i> Add Assessment</button>
        </div>
    </div>

    <div class="sc-table-wrap">
        <table class="sc-table">
            <thead><tr><th>Title</th><th>Type</th><th>Category</th><th>Questions</th><th>Difficulty</th><th>Attempts</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($tests as $test)
                    <tr>
                        <td class="fw-semibold text-slate-800">{{ $test->title }}</td>
                        <td><span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }}">{{ $test->kind }}</span></td>
                        @if ($test->isMixed())
                            @php $sections = $test->sections(); @endphp
                            <td class="text-nowrap" title="Draws from several categories. Section sizes are set in the database seeder, not in this form.">
                                <span class="sc-badge neutral">Mixed</span>
                                <span class="small-xs text-slate-500">{{ $sections->map(fn ($s) => $s['category']->name . ' ' . $s['count'])->join(', ') }}</span>
                            </td>
                            <td>{{ $sections->sum('count') }}</td>
                        @else
                            <td class="text-nowrap">{{ $test->category->name }}</td>
                            <td>{{ $test->question_count }}</td>
                        @endif
                        <td><span class="sc-badge {{ Ui::difficultyTone($test->difficulty) }}">{{ $test->difficulty }}</span></td>
                        <td>{{ Ui::number($test->attempts) }}</td>
                        <td>
                            @include('admin.partials.row-actions', [
                                'modal' => 'testModal',
                                'updateUrl' => route('admin.assessments.update', $test),
                                'record' => $test->only(['title', 'slug', 'description', 'category_id', 'kind', 'question_count', 'duration_minutes', 'difficulty', 'exam_id']),
                                'deleteUrl' => route('admin.assessments.destroy', $test),
                                'deleteTitle' => 'Delete assessment?',
                                'deleteMessage' => "This will permanently remove \"{$test->title}\". Past results that reference it are kept.",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-slate-400 py-4">No assessments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('admin.partials.modal-open', ['id' => 'testModal', 'entity' => 'Assessment', 'storeUrl' => route('admin.assessments.store'), 'size' => 'modal-lg',
    'defaults' => ['category_id' => $categories->first()?->id, 'kind' => 'Practice', 'question_count' => 20, 'duration_minutes' => 20, 'difficulty' => 'Mixed', 'exam_id' => '']])
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="test-title">Title</label>
            <input class="form-control" id="test-title" name="title" required value="{{ old('title') }}">
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="test-slug">Slug</label>
            <input class="form-control" id="test-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Lowercase letters, numbers and hyphens" value="{{ old('slug') }}">
        </div>
    </div>
    <div>
        <label class="form-label" for="test-description">Description</label>
        <input class="form-control" id="test-description" name="description" required value="{{ old('description') }}">
    </div>
    <div class="row g-3">
        <div class="col-sm-4">
            <label class="form-label" for="test-category">Category</label>
            <select class="form-select" id="test-category" name="category_id" required>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="test-kind">Type</label>
            <select class="form-select" id="test-kind" name="kind">
                <option value="Practice" @selected(old('kind', 'Practice') === 'Practice')>Practice</option>
                <option value="Mock" @selected(old('kind') === 'Mock')>Mock</option>
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="test-exam">Linked exam (optional)</label>
            <select class="form-select" id="test-exam" name="exam_id">
                <option value="">None</option>
                @foreach ($exams as $e)<option value="{{ $e->id }}" @selected((string) old('exam_id') === (string) $e->id)>{{ $e->name }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-4">
            <label class="form-label" for="test-count">Questions</label>
            <input class="form-control" id="test-count" name="question_count" type="number" min="1" max="200" required value="{{ old('question_count', 20) }}">
        </div>
        <div class="col-4">
            <label class="form-label" for="test-duration">Duration (min)</label>
            <input class="form-control" id="test-duration" name="duration_minutes" type="number" min="0" required value="{{ old('duration_minutes', 20) }}">
        </div>
        <div class="col-4">
            <label class="form-label" for="test-difficulty">Difficulty</label>
            <select class="form-select" id="test-difficulty" name="difficulty">
                @foreach (Ui::DIFFICULTIES as $d)<option value="{{ $d }}" @selected(old('difficulty', 'Mixed') === $d)>{{ $d }}</option>@endforeach
            </select>
        </div>
    </div>
@include('admin.partials.modal-close')
@endsection
