@extends('layouts.admin')

@section('page-title', $pageTitle)

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">{{ $pageTitle }}</h1>
            <p class="page-sub">Review community-submitted questions before they go live.</p>
        </div>
        <form method="GET" action="{{ route($routeName) }}" data-no-loading>
            <select name="status" class="form-select" data-autosubmit aria-label="Filter by status" style="max-width: 200px;">
                @foreach (array_merge(['All'], Ui::STATUSES) as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
            </select>
        </form>
    </div>

    @if ($submissions->isEmpty())
        @include('partials.empty-state', ['icon' => 'inbox', 'title' => 'Nothing here', 'description' => 'No submissions match this filter right now.'])
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($submissions as $s)
                @php
                    $review = [
                        'question' => $s->question, 'category' => $s->category, 'subject' => $s->subject, 'difficulty' => $s->difficulty,
                        'difficultyTone' => Ui::difficultyTone($s->difficulty), 'meta' => "{$s->source} · {$s->year}", 'correct' => $s->correct_answer,
                        'options' => $s->options(), 'explanation' => $s->explanation,
                        'submittedBy' => 'Submitted by ' . ($s->submittedBy?->name ?? 'Unknown') . ' · ' . Ui::relative($s->submitted_at),
                    ];
                @endphp
                <button type="button" class="sc-card sc-card-hover p-sm text-start d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 w-100"
                        data-action="{{ route('admin.submissions.update', $s) }}" data-review='@json($review)'>
                    <div class="min-w-0">
                        <p class="mb-0 small fw-semibold text-slate-800 line-clamp-1">{{ $s->question }}</p>
                        <div class="mt-1 d-flex flex-wrap align-items-center gap-2 small-xs text-slate-500">
                            <span>{{ $s->category }}</span><span class="dot"></span>
                            <span>By {{ $s->submittedBy?->name ?? 'Unknown' }}</span><span class="dot"></span>
                            <span>{{ Ui::relative($s->submitted_at) }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="sc-badge {{ Ui::difficultyTone($s->difficulty) }}">{{ $s->difficulty }}</span>
                        <span class="sc-badge {{ Ui::statusTone($s->status) }}">{{ $s->status }}</span>
                    </div>
                </button>
            @endforeach
        </div>
    @endif
</div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h2 class="modal-title">Review Question</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="sc-badge brand" data-field="category"></span>
                        <span class="sc-badge neutral" data-field="subject"></span>
                        <span class="sc-badge diff-badge" data-field="difficulty"></span>
                        <span class="small-xs text-slate-400" data-field="meta"></span>
                    </div>
                    <p class="mb-0 small fw-semibold text-slate-900 lh-relaxed" data-field="question"></p>
                    <div class="row g-2">
                        @foreach (['A', 'B', 'C', 'D'] as $key)
                            <div class="col-sm-6">
                                <div class="review-option border rounded-3 px-3 py-2 small text-slate-600" data-key="{{ $key }}"><span class="fw-bold">{{ $key }}.</span> <span class="text"></span></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="rounded-3 bg-slate-50 p-3 small text-slate-600"><span class="fw-semibold text-slate-700">Explanation: </span><span data-field="explanation"></span></div>
                    <p class="mb-0 small-xs text-slate-400" data-field="submittedBy"></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="status" value="Needs Revision" class="btn btn-outline btn-sm">Needs Revision</button>
                    <button type="submit" name="status" value="Rejected" class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i> Reject</button>
                    <button type="submit" name="status" value="Approved" class="btn btn-primary btn-sm"><i class="bi bi-check-lg"></i> Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
