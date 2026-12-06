@extends('layouts.admin')

@section('page-title', 'MCQ Management')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">MCQ Management</h1>
            <p class="page-sub">{{ Ui::number($questions->total()) }} questions match the current filters.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.review') }}" class="btn btn-outline btn-sm"><i class="bi bi-inbox"></i> Review member submissions</a>
            <a href="{{ route('admin.questions.import') }}" class="btn btn-outline btn-sm"><i class="bi bi-upload"></i> Import CSV</a>
            <button type="button" class="btn btn-primary btn-sm" data-modal-create="#questionModal" @disabled($categories->isEmpty())><i class="bi bi-plus-lg"></i> Add Question</button>
        </div>
    </div>

    <form method="GET" class="filter-bar" data-no-loading>
        <div class="input-icon flex-grow-1">
            <i class="bi bi-search"></i>
            <input class="form-control" name="q" value="{{ $search }}" placeholder="Search question text or topic…" data-autosubmit-debounce aria-label="Search questions">
        </div>
        <select name="category" class="form-select" data-autosubmit aria-label="Category" style="max-width: 200px">
            <option value="">All Categories</option>
            @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected($categorySlug === $c->slug)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="status" class="form-select" data-autosubmit aria-label="Status" style="max-width: 180px">
            @foreach (array_merge(['All'], Ui::STATUSES) as $s)<option value="{{ $s === 'All' ? '' : $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
        </select>
    </form>

    <form method="POST" action="{{ route('admin.questions.bulk') }}" id="bulkForm">
        @csrf
        <div id="bulkBar" class="d-none d-flex flex-wrap align-items-center justify-content-between gap-3 rounded-xl bg-brand-50 px-3 py-2 mb-3">
            <p class="mb-0 small fw-semibold" style="color: var(--brand-700)"><span class="count">0</span> selected</p>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" name="action" value="Approved" class="btn btn-outline btn-sm" data-no-loading><i class="bi bi-check-lg"></i> Bulk Approve</button>
                <button type="submit" name="action" value="Rejected" class="btn btn-outline btn-sm" data-no-loading><i class="bi bi-x-lg"></i> Bulk Reject</button>
                <button type="button" class="btn btn-danger btn-sm" id="bulkDelete"><i class="bi bi-trash"></i> Bulk Delete</button>
            </div>
        </div>

        @if ($questions->isEmpty())
            @include('partials.empty-state', ['icon' => 'search', 'title' => 'No questions found', 'description' => 'Try adjusting your search or filters.'])
        @else
            <div class="sc-table-wrap">
                <table class="sc-table">
                    <thead>
                        <tr>
                            <th style="width:2.5rem"><input type="checkbox" class="form-check-input" id="selectAll" aria-label="Select all"></th>
                            <th>Question</th><th>Category</th><th>Difficulty</th><th>Status</th><th>Submitted By</th><th>Created</th><th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($questions as $q)
                            <tr>
                                <td><input type="checkbox" class="form-check-input row-check" name="ids[]" value="{{ $q->id }}" aria-label="Select question"></td>
                                <td style="max-width: 22rem;"><p class="mb-0 fw-medium text-slate-800 line-clamp-2">{{ $q->text }}</p></td>
                                <td class="text-nowrap">{{ $q->category->name }}</td>
                                <td><span class="sc-badge {{ Ui::difficultyTone($q->difficulty) }}">{{ $q->difficulty }}</span></td>
                                <td><span class="sc-badge {{ Ui::statusTone($q->status) }}">{{ $q->status }}</span></td>
                                <td class="text-nowrap">{{ $q->created_by_name }}</td>
                                <td class="text-nowrap">{{ Ui::date($q->created_at) }}</td>
                                <td>
                                    @php
                                        $record = $q->only(['text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation', 'category_id', 'subject', 'topic', 'difficulty', 'source', 'year', 'status']);
                                        $record['tags'] = implode(', ', $q->tags ?? []);
                                    @endphp
                                    <div class="d-flex justify-content-end gap-1">
                                        <button type="button" class="btn-icon text-slate-500" aria-label="Edit" data-modal-edit="#questionModal"
                                                data-action="{{ route('admin.questions.update', $q) }}" data-record='@json($record)'>
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        @if ($q->status !== 'Approved')
                                            <button type="button" class="btn-icon success single-action" data-id="{{ $q->id }}" data-action="Approved" aria-label="Approve"><i class="bi bi-check-lg"></i></button>
                                        @endif
                                        <button type="button" class="btn-icon danger single-action" data-id="{{ $q->id }}" data-action="delete" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </form>

    {{-- Hidden single-row action form (kept separate so it doesn't pick up the bulk checkboxes) --}}
    <form method="POST" action="{{ route('admin.questions.bulk') }}" id="singleForm" class="d-none" data-confirm-title="Delete question?" data-confirm-label="Delete">
        @csrf
        <input type="hidden" name="ids[]" id="singleId">
        <input type="hidden" name="action" id="singleAction">
    </form>

    <div>{{ $questions->links() }}</div>
</div>

@php $subjectMap = $categories->mapWithKeys(fn ($c) => [$c->id => $c->subjects->pluck('name')]); @endphp
@include('admin.partials.modal-open', ['id' => 'questionModal', 'entity' => 'Question', 'storeUrl' => route('admin.questions.store'), 'size' => 'modal-lg',
    'defaults' => ['category_id' => $categories->first()?->id, 'correct_answer' => 'A', 'difficulty' => 'Medium', 'status' => 'Approved', 'year' => date('Y'), 'source' => 'StudyCirclePak Team']])
    <div>
        <label class="form-label" for="q-text">Question</label>
        <textarea class="form-control" id="q-text" name="text" rows="3" required>{{ old('text') }}</textarea>
    </div>
    <div class="row g-3">
        @foreach (['a', 'b', 'c', 'd'] as $k)
            <div class="col-sm-6">
                <label class="form-label" for="q-opt-{{ $k }}">Option {{ strtoupper($k) }}</label>
                <input class="form-control" id="q-opt-{{ $k }}" name="option_{{ $k }}" required value="{{ old('option_' . $k) }}">
            </div>
        @endforeach
    </div>
    <div class="row g-3">
        <div class="col-sm-4">
            <label class="form-label" for="q-correct">Correct answer</label>
            <select class="form-select" id="q-correct" name="correct_answer">
                @foreach (['A', 'B', 'C', 'D'] as $k)<option value="{{ $k }}" @selected(old('correct_answer', 'A') === $k)>Option {{ $k }}</option>@endforeach
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="q-difficulty">Difficulty</label>
            <select class="form-select" id="q-difficulty" name="difficulty">
                @foreach (['Easy', 'Medium', 'Hard'] as $d)<option value="{{ $d }}" @selected(old('difficulty', 'Medium') === $d)>{{ $d }}</option>@endforeach
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="q-status">Status</label>
            <select class="form-select" id="q-status" name="status">
                @foreach (Ui::STATUSES as $s)<option value="{{ $s }}" @selected(old('status', 'Approved') === $s)>{{ $s }}</option>@endforeach
            </select>
            <div class="form-text">Only "Approved" questions appear on the site.</div>
        </div>
    </div>
    <div>
        <label class="form-label" for="q-explanation">Explanation</label>
        <textarea class="form-control" id="q-explanation" name="explanation" rows="2" required>{{ old('explanation') }}</textarea>
    </div>
    <div class="row g-3">
        <div class="col-sm-4">
            <label class="form-label" for="q-category">Category</label>
            <select class="form-select" id="q-category" name="category_id" required>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="q-subject">Subject</label>
            <input class="form-control" id="q-subject" name="subject" list="q-subject-list" required value="{{ old('subject') }}" autocomplete="off">
            <datalist id="q-subject-list"></datalist>
            <div class="form-text">Pick one or type a new one.</div>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="q-topic">Topic <span class="text-slate-400 fw-normal">(optional)</span></label>
            <input class="form-control" id="q-topic" name="topic" value="{{ old('topic') }}">
        </div>
    </div>
    <div class="row g-3">
        <div class="col-sm-5">
            <label class="form-label" for="q-source">Source / Exam</label>
            <input class="form-control" id="q-source" name="source" required value="{{ old('source', 'StudyCirclePak Team') }}">
        </div>
        <div class="col-sm-3">
            <label class="form-label" for="q-year">Year</label>
            <input class="form-control" id="q-year" name="year" type="number" min="1950" max="{{ date('Y') + 1 }}" required value="{{ old('year', date('Y')) }}">
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="q-tags">Tags <span class="text-slate-400 fw-normal">(optional)</span></label>
            <input class="form-control" id="q-tags" name="tags" placeholder="planets, solar-system" value="{{ old('tags') }}">
        </div>
    </div>
@include('admin.partials.modal-close')
@endsection

@push('scripts')
<script>
    // Subject suggestions follow the chosen category.
    var subjectMap = @json($subjectMap);
    function fillSubjects() {
        var $list = $('#q-subject-list').empty();
        (subjectMap[$('#q-category').val()] || []).forEach(function (s) { $list.append($('<option>').val(s)); });
    }
    $('#q-category').on('change', fillSubjects);
    $('#questionModal').on('shown.bs.modal', fillSubjects);
</script>
<script>
    $('.single-action').on('click', function () {
        var $form = $('#singleForm');
        $('#singleId').val($(this).data('id'));
        $('#singleAction').val($(this).data('action'));
        if ($(this).data('action') === 'delete') {
            $form.attr('data-confirm', 'This will permanently remove this question from the bank. This action cannot be undone.');
        } else {
            $form.removeAttr('data-confirm');
        }
        $form.removeData('confirmed').trigger('submit');
    });
    $('#bulkDelete').on('click', function () {
        var $form = $('#bulkForm');
        var n = $('.row-check:checked').length;
        $form.find('input[name=action][type=hidden]').remove();
        $form.append('<input type="hidden" name="action" value="delete">');
        $form.attr({ 'data-confirm': 'This will permanently remove ' + n + ' question(s) from the bank. This action cannot be undone.', 'data-confirm-title': 'Delete selected questions?', 'data-confirm-label': 'Delete' });
        $form.removeData('confirmed').trigger('submit');
    });
    // Approve/Reject buttons submit directly — don't let a leftover delete confirmation intercept them.
    $('#bulkForm button[name=action]').on('click', function () {
        $('#bulkForm').removeAttr('data-confirm').find('input[name=action][type=hidden]').remove();
    });
</script>
@endpush
