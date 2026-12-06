@extends('layouts.admin')

@section('page-title', 'Exams')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Exams</h1>
            <p class="page-sub">{{ $exams->count() }} exam categories configured.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-modal-create="#examModal"><i class="bi bi-plus-lg"></i> Add Exam</button>
    </div>

    <div class="sc-table-wrap">
        <table class="sc-table">
            <thead><tr><th>Exam</th><th>Organization</th><th>Open Jobs</th><th>Applicants</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($exams as $exam)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="icon-tile xs tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
                                <span class="fw-semibold text-slate-800">{{ $exam->name }}</span>
                            </div>
                        </td>
                        <td>{{ $exam->organization }}</td>
                        <td>{{ $exam->job_count }}</td>
                        <td>{{ $exam->applicants }}</td>
                        <td><span class="sc-badge {{ $exam->status === 'Open' ? 'success' : 'neutral' }}">{{ $exam->status }}</span></td>
                        <td>
                            @include('admin.partials.row-actions', [
                                'modal' => 'examModal',
                                'updateUrl' => route('admin.exams.update', $exam),
                                'record' => $exam->only(['name', 'slug', 'organization', 'description', 'icon', 'job_count', 'applicants', 'status']) + ['category_tags' => implode(', ', $exam->category_tags ?? [])],
                                'deleteUrl' => route('admin.exams.destroy', $exam),
                                'deleteTitle' => 'Delete exam?',
                                'deleteMessage' => "This will permanently remove \"{$exam->name}\". Its mock tests will be kept but unlinked from this exam.",
                            ])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('admin.partials.modal-open', ['id' => 'examModal', 'entity' => 'Exam', 'storeUrl' => route('admin.exams.store'), 'size' => 'modal-lg',
    'defaults' => ['icon' => 'Landmark', 'job_count' => 0, 'applicants' => '0', 'status' => 'Open']])
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="form-label" for="exam-name">Name</label>
            <input class="form-control" id="exam-name" name="name" required value="{{ old('name') }}">
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="exam-slug">Slug</label>
            <input class="form-control" id="exam-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Lowercase letters, numbers and hyphens" value="{{ old('slug') }}">
        </div>
    </div>
    <div>
        <label class="form-label" for="exam-org">Organization</label>
        <input class="form-control" id="exam-org" name="organization" required value="{{ old('organization') }}">
    </div>
    <div>
        <label class="form-label" for="exam-description">Description</label>
        <textarea class="form-control" id="exam-description" name="description" rows="2" required>{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="form-label" for="exam-tags">Category tags</label>
        <input class="form-control" id="exam-tags" name="category_tags" value="{{ old('category_tags') }}">
        <div class="form-text">Comma-separated, e.g. General Knowledge, English</div>
    </div>
    <div class="row g-3">
        <div class="col-6 col-sm-3">
            <label class="form-label" for="exam-jobcount">Open jobs</label>
            <input class="form-control" id="exam-jobcount" name="job_count" type="number" min="0" required value="{{ old('job_count', 0) }}">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="exam-applicants">Applicants</label>
            <input class="form-control" id="exam-applicants" name="applicants" required value="{{ old('applicants', '0') }}">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="exam-icon">Icon</label>
            <select class="form-select" id="exam-icon" name="icon">
                @foreach (array_keys(Ui::ICONS) as $name)<option value="{{ $name }}" @selected(old('icon', 'Landmark') === $name)>{{ $name }}</option>@endforeach
            </select>
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label" for="exam-status">Status</label>
            <select class="form-select" id="exam-status" name="status">
                <option value="Open" @selected(old('status', 'Open') === 'Open')>Open</option>
                <option value="Closed" @selected(old('status') === 'Closed')>Closed</option>
            </select>
        </div>
    </div>
@include('admin.partials.modal-close')
@endsection
