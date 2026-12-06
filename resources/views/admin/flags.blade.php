@extends('layouts.admin')

@section('page-title', 'Reported Questions')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Reported Questions</h1>
            <p class="page-sub">Questions visitors flagged with the Report button. {{ $openCount }} open.</p>
        </div>
        <form method="GET" action="{{ route('admin.flags') }}" data-no-loading>
            <select name="status" class="form-select" data-autosubmit aria-label="Filter by status" style="max-width: 200px;">
                @foreach (\App\Models\QuestionReport::STATUSES as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
            </select>
        </form>
    </div>

    @if ($reports->isEmpty())
        @include('partials.empty-state', ['icon' => 'flag', 'title' => 'Nothing here', 'description' => "No {$status} reports right now."])
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($reports as $report)
                @php $q = $report->question; @endphp
                <div class="sc-card p-md">
                    <div class="d-flex flex-wrap align-items-center gap-2 small-xs text-slate-500">
                        <span class="sc-badge danger">{{ $report->reasonLabel() }}</span>
                        @if ($q)
                            <span class="sc-badge brand">{{ $q->category?->name }}</span>
                            <span class="sc-badge neutral">{{ $q->subject }}</span>
                            <span class="sc-badge {{ Ui::statusTone($q->status) }}">{{ $q->status }}</span>
                        @endif
                        <span>By {{ $report->user?->name ?? 'Guest' }}</span><span class="dot"></span>
                        <span>{{ Ui::relative($report->created_at) }}</span>
                    </div>

                    @if ($q)
                        <p class="mt-3 mb-2 small fw-semibold text-slate-900 lh-relaxed">#{{ $q->id }} · {{ $q->text }}</p>
                        <div class="row g-2 small">
                            @foreach ($q->options() as $key => $text)
                                <div class="col-sm-6">
                                    <div class="border rounded-3 px-3 py-2 {{ $key === $q->correct_answer ? 'border-success bg-success-subtle fw-semibold' : 'text-slate-600' }}">
                                        <span class="fw-bold">{{ $key }}.</span> {{ $text }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 mb-0 small text-slate-500">This question has since been deleted.</p>
                    @endif

                    @if ($report->details)
                        <div class="mt-3 rounded-3 bg-slate-50 p-3 small text-slate-600"><span class="fw-semibold text-slate-700">Reporter's note: </span>{{ $report->details }}</div>
                    @endif

                    <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
                        @if ($q)
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.questions', ['q' => \Illuminate\Support\Str::limit($q->text, 60, '')]) }}" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Edit question</a>
                            @endif
                            @if ($q->status === 'Approved')
                                <a href="{{ $q->url() }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><i class="bi bi-box-arrow-up-right"></i> View live</a>
                            @endif
                        @endif
                        @if ($report->status === 'Open')
                            <form method="POST" action="{{ route('admin.flags.update', $report) }}" class="d-flex flex-wrap gap-2 ms-sm-auto">
                                @csrf @method('PATCH')
                                @if ($q && $q->status === 'Approved')
                                    <button type="submit" name="status" value="Resolved" onclick="this.form.unpublish.value=1" class="btn btn-outline btn-sm">Unpublish question</button>
                                @endif
                                <input type="hidden" name="unpublish" value="0">
                                <button type="submit" name="status" value="Dismissed" class="btn btn-outline btn-sm">Dismiss</button>
                                <button type="submit" name="status" value="Resolved" class="btn btn-primary btn-sm">Mark resolved</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.flags.update', $report) }}" class="ms-sm-auto">
                                @csrf @method('PATCH')
                                <button type="submit" name="status" value="Open" class="btn btn-ghost btn-sm">Reopen</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $reports->links() }}</div>
    @endif
</div>
@endsection
