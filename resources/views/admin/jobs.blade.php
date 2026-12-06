@extends('layouts.admin')

@section('page-title', 'Jobs')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Jobs</h1>
            <p class="page-sub">Post job advertisements. Postings close automatically after their last date.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-modal-create="#jobModal"><i class="bi bi-plus-lg"></i> Post a Job</button>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @foreach (['all' => 'All', 'open' => 'Open', 'closed' => 'Closed'] as $key => $label)
            <a href="{{ route('admin.jobs', $key === 'all' ? [] : ['show' => $key]) }}" class="sc-badge {{ $filter === $key ? 'brand' : 'neutral' }} text-decoration-none">{{ $label }} ({{ $counts[$key] }})</a>
        @endforeach
    </div>

    @if ($postings->isEmpty())
        <div class="sc-card p-lg text-center">
            <span class="icon-tile tone-brand mx-auto"><i class="bi bi-briefcase"></i></span>
            <p class="mt-3 mb-1 fw-semibold text-slate-800">{{ $filter === 'all' ? 'No jobs posted yet' : 'No ' . $filter . ' jobs' }}</p>
            <p class="mb-0 small text-slate-500">Click <strong>Post a Job</strong> to publish your first job advertisement.</p>
        </div>
    @else
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>Job</th><th>Exam group</th><th>Posts</th><th>Posted</th><th>Last date</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach ($postings as $posting)
                        @php $open = $posting->isOpen(); @endphp
                        <tr>
                            <td>
                                <a href="{{ $posting->url() }}" target="_blank" class="fw-semibold text-slate-800 hover-brand">{{ $posting->title }}</a>
                                <div class="small-xs text-slate-500">{{ $posting->organization }}{{ $posting->testing_agency ? ' · via ' . $posting->testing_agency : '' }}</div>
                            </td>
                            <td class="small">{{ $posting->exam?->name ?? '—' }}</td>
                            <td>{{ $posting->posts ?? '—' }}</td>
                            <td class="small text-nowrap">{{ $posting->posted_on->format('d M Y') }}</td>
                            <td class="small text-nowrap">
                                {{ $posting->last_date?->format('d M Y') ?? '—' }}
                                @if ($open && $posting->last_date)<div class="small-xs text-slate-500">{{ $posting->deadlineLabel() }}</div>@endif
                            </td>
                            <td>
                                <span class="sc-badge {{ $open ? 'success' : 'neutral' }}">{{ $open ? 'Open' : 'Closed' }}</span>
                                @if (! $open && $posting->status === 'Open')<div class="small-xs text-slate-500">Date passed</div>@endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <form method="POST" action="{{ route('admin.jobs.toggle', $posting) }}" class="d-inline" data-no-loading>
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-link p-0 small-xs fw-semibold text-decoration-none {{ $posting->status === 'Open' ? 'text-danger' : 'text-success' }}">
                                            {{ $posting->status === 'Open' ? 'Close' : 'Reopen' }}
                                        </button>
                                    </form>
                                    @include('admin.partials.row-actions', [
                                        'modal' => 'jobModal',
                                        'updateUrl' => route('admin.jobs.update', $posting),
                                        'record' => $posting->only(['title', 'organization', 'slug', 'exam_id', 'testing_agency', 'posts', 'pay_scale', 'qualification', 'age_limit', 'location', 'apply_url', 'advertisement_url', 'description', 'status'])
                                            + ['posted_on' => $posting->posted_on->toDateString(), 'last_date' => $posting->last_date?->toDateString()],
                                        'deleteUrl' => route('admin.jobs.destroy', $posting),
                                        'deleteTitle' => 'Delete job?',
                                        'deleteMessage' => "This will permanently remove \"{$posting->title}\". To keep it visible as an expired posting, close it instead.",
                                    ])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $postings])
    @endif

    <div class="mt-4">
        <h2 class="fs-6 fw-bold text-slate-900 mb-1">Exam groups</h2>
        <p class="small text-slate-500 mb-3">The broad groups shown on the Jobs &amp; Exams page (link each job to one so candidates find the right mock tests). Add or edit groups under <a href="{{ route('admin.exams.index') }}">Exams</a>.</p>
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>Exam group</th><th>Organization</th><th>Jobs posted</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach ($exams as $exam)
                        <tr>
                            <td><span class="fw-semibold text-slate-800">{{ $exam->name }}</span></td>
                            <td>{{ $exam->organization }}</td>
                            <td>{{ $exam->job_postings_count }}</td>
                            <td><span class="sc-badge {{ $exam->status === 'Open' ? 'success' : 'neutral' }}">{{ $exam->status }}</span></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.exams.toggle', $exam) }}" class="d-inline" data-no-loading>
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-link p-0 small-xs fw-semibold text-decoration-none {{ $exam->status === 'Open' ? 'text-danger' : 'text-success' }}">
                                        {{ $exam->status === 'Open' ? 'Close group' : 'Reopen group' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.partials.modal-open', ['id' => 'jobModal', 'entity' => 'Job', 'storeUrl' => route('admin.jobs.store'), 'size' => 'modal-lg',
    'defaults' => ['posted_on' => today()->toDateString(), 'status' => 'Open']])
    <div>
        <label class="form-label" for="job-title">Job title</label>
        <input class="form-control" id="job-title" name="title" required maxlength="255" placeholder="e.g. Assistant Director (BS-17)" value="{{ old('title') }}">
    </div>
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="job-org">Department / organisation</label>
            <input class="form-control" id="job-org" name="organization" required maxlength="255" placeholder="e.g. Federal Investigation Agency" value="{{ old('organization') }}">
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="job-agency">Testing agency <span class="text-slate-400">(optional)</span></label>
            <input class="form-control" id="job-agency" name="testing_agency" maxlength="100" placeholder="e.g. FPSC, PPSC, NTS" value="{{ old('testing_agency') }}">
        </div>
    </div>
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="job-exam">Exam group <span class="text-slate-400">(optional)</span></label>
            <select class="form-select" id="job-exam" name="exam_id">
                <option value="">— None —</option>
                @foreach ($exams as $exam)<option value="{{ $exam->id }}" @selected((string) old('exam_id') === (string) $exam->id)>{{ $exam->name }}</option>@endforeach
            </select>
            <div class="form-text">Links the job page to matching mock tests.</div>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="job-location">Location <span class="text-slate-400">(optional)</span></label>
            <input class="form-control" id="job-location" name="location" maxlength="255" placeholder="e.g. Islamabad / All Pakistan" value="{{ old('location') }}">
        </div>
    </div>
    <div class="row g-3">
        <div class="col-6 col-sm-3">
            <label class="form-label" for="job-posts">No. of posts</label>
            <input class="form-control" id="job-posts" name="posts" type="number" min="1" placeholder="e.g. 25" value="{{ old('posts') }}">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="job-pay">Pay scale</label>
            <input class="form-control" id="job-pay" name="pay_scale" maxlength="100" placeholder="e.g. BPS-17" value="{{ old('pay_scale') }}">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="job-age">Age limit</label>
            <input class="form-control" id="job-age" name="age_limit" maxlength="100" placeholder="e.g. 21–30 years" value="{{ old('age_limit') }}">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="job-status">Status</label>
            <select class="form-select" id="job-status" name="status">
                <option value="Open" @selected(old('status', 'Open') === 'Open')>Open</option>
                <option value="Closed" @selected(old('status') === 'Closed')>Closed</option>
            </select>
        </div>
    </div>
    <div>
        <label class="form-label" for="job-qualification">Qualification <span class="text-slate-400">(optional)</span></label>
        <input class="form-control" id="job-qualification" name="qualification" maxlength="500" placeholder="e.g. 16 years education (BS/MA/MSc) in any discipline" value="{{ old('qualification') }}">
    </div>
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="job-posted">Posted on</label>
            <input class="form-control" id="job-posted" name="posted_on" type="date" required value="{{ old('posted_on', today()->toDateString()) }}">
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="job-last">Last date to apply <span class="text-slate-400">(optional)</span></label>
            <input class="form-control" id="job-last" name="last_date" type="date" value="{{ old('last_date') }}">
            <div class="form-text">The job closes automatically after this date.</div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="job-apply">Apply link <span class="text-slate-400">(optional)</span></label>
            <input class="form-control" id="job-apply" name="apply_url" type="url" maxlength="500" placeholder="https://..." value="{{ old('apply_url') }}">
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="job-ad">Advertisement link <span class="text-slate-400">(optional)</span></label>
            <input class="form-control" id="job-ad" name="advertisement_url" type="url" maxlength="500" placeholder="https://... (image or PDF)" value="{{ old('advertisement_url') }}">
        </div>
    </div>
    <div>
        <label class="form-label" for="job-description">Details <span class="text-slate-400">(optional)</span></label>
        <textarea class="form-control" id="job-description" name="description" rows="5" maxlength="10000" placeholder="How to apply, test pattern, documents required, important dates...">{{ old('description') }}</textarea>
        <div class="form-text">Plain text; line breaks are kept.</div>
    </div>
    <div>
        <label class="form-label" for="job-slug">URL slug <span class="text-slate-400">(optional)</span></label>
        <input class="form-control" id="job-slug" name="slug" maxlength="191" pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Lowercase letters, numbers and hyphens" value="{{ old('slug') }}">
        <div class="form-text">Leave blank to create one from the title.</div>
    </div>
@include('admin.partials.modal-close')
@endsection
