@extends('layouts.admin')

@section('page-title', 'Import MCQs')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Import MCQs</h1>
            <p class="page-sub">Upload many questions at once from a CSV file.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.questions') }}" class="btn btn-outline btn-sm"><i class="bi bi-arrow-left"></i> Back to MCQs</a>
            <a href="{{ route('admin.questions.import.template') }}" class="btn btn-outline btn-sm" data-no-loading><i class="bi bi-download"></i> Download template</a>
        </div>
    </div>

    @if ($report)
        <div class="sc-card p-lg d-flex flex-column gap-3">
            <h2 class="small fw-bold text-slate-800 mb-0">
                {{ $report['dry_run'] ? 'Test run result' : 'Import result' }}
                <span class="fw-normal text-slate-500">· {{ $report['file'] }}</span>
            </h2>
            @if ($report['dry_run'])
                <p class="mb-0 small text-slate-600">This was a test run. Nothing was saved. Untick "Test run only" and upload again to import.</p>
            @endif
            <div class="row g-3">
                @foreach ([
                    [$report['dry_run'] ? 'Ready to import' : 'Imported', $report['imported'], 'success'],
                    ['Duplicates skipped', $report['duplicates'], 'neutral'],
                    ['Rows with errors', count($report['errors']), count($report['errors']) ? 'danger' : 'neutral'],
                    ['Rows read', $report['total'], 'neutral'],
                ] as [$label, $value, $tone])
                    <div class="col-6 col-md-3">
                        <div class="rounded-3 bg-slate-50 p-3">
                            <p class="mb-1 small-xs text-slate-500">{{ $label }}</p>
                            <p class="mb-0 fs-5 fw-bold {{ $tone === 'danger' ? 'text-danger' : ($tone === 'success' ? 'text-success' : 'text-slate-800') }}">{{ Ui::number($value) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($report['subjects_created'])
                <p class="mb-0 small text-slate-600"><span class="fw-semibold">New subjects {{ $report['dry_run'] ? 'that will be' : '' }} created:</span> {{ implode(', ', array_unique($report['subjects_created'])) }}</p>
            @endif
            @if ($report['errors'])
                <div>
                    <p class="small fw-semibold text-slate-700 mb-2">Rows that were not imported</p>
                    <div class="sc-table-wrap" style="max-height: 18rem; overflow-y: auto;">
                        <table class="sc-table">
                            <thead><tr><th style="width: 6rem">Line</th><th>Problem</th></tr></thead>
                            <tbody>
                                @foreach ($report['errors'] as $line => $message)
                                    <tr><td>{{ is_int($line) && $line > 0 ? $line : '—' }}</td><td>{{ $message }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('admin.questions.import.store') }}" enctype="multipart/form-data" class="sc-card p-lg d-flex flex-column gap-3">
        @csrf
        <div>
            <label class="form-label" for="import-file">CSV file</label>
            <input class="form-control" type="file" id="import-file" name="file" accept=".csv,text/csv" required>
            <div class="form-text">Max 10 MB, UTF-8. In Excel, use File › Save As › "CSV UTF-8 (Comma delimited)".</div>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="import-status">Status for rows without one</label>
                <select class="form-select" id="import-status" name="status">
                    @foreach (Ui::STATUSES as $s)<option value="{{ $s }}" @selected(old('status', 'Pending') === $s)>{{ $s }}</option>@endforeach
                </select>
                <div class="form-text">Choose "Pending" to review questions before they go live.</div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="import-source">Source for rows without one</label>
                <input class="form-control" id="import-source" name="source" value="{{ old('source', 'StudyCirclePak Team') }}">
            </div>
        </div>
        <div class="form-check">
            <input type="hidden" name="dry_run" value="0">
            <input class="form-check-input" type="checkbox" id="import-dry" name="dry_run" value="1" @checked(old('dry_run'))>
            <label class="form-check-label small" for="import-dry">Test run only. Check the file and report problems without saving anything.</label>
        </div>
        <div><button type="submit" class="btn btn-primary btn-md"><i class="bi bi-upload"></i> Import questions</button></div>
    </form>

    <div class="sc-card p-lg d-flex flex-column gap-3">
        <h2 class="small fw-bold text-slate-800 mb-0">File format</h2>
        <p class="mb-0 small text-slate-600">The first row must contain column headers. Columns can be in any order, and unknown columns are ignored.</p>
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>Column</th><th>Required</th><th>Notes</th></tr></thead>
                <tbody>
                    @foreach ([
                        ['question', true, 'The question text.'],
                        ['option_a … option_d', true, 'The four answer choices. They must all be different.'],
                        ['correct_answer', true, 'A, B, C or D (1–4 also accepted).'],
                        ['explanation', true, 'Why the answer is correct. Shown to learners after answering.'],
                        ['category', true, 'Category slug or name (see the list below).'],
                        ['subject', true, 'Subject within the category. New subjects are created automatically.'],
                        ['topic', false, 'Defaults to the subject.'],
                        ['difficulty', false, 'Easy, Medium or Hard. Defaults to Medium.'],
                        ['source', false, 'e.g. StudyCirclePak Team. Defaults to the value chosen above.'],
                        ['year', false, 'Four-digit year. Defaults to the current year.'],
                        ['tags', false, 'Separate with | ; or , for example planets|solar-system'],
                        ['status', false, implode(', ', Ui::STATUSES) . '. Defaults to the value chosen above.'],
                    ] as [$col, $req, $note])
                        <tr>
                            <td class="text-nowrap fw-medium text-slate-800">{{ $col }}</td>
                            <td>@if ($req)<span class="sc-badge brand">Required</span>@else<span class="sc-badge neutral">Optional</span>@endif</td>
                            <td class="small text-slate-600">{{ $note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mb-0 small text-slate-600">Rows whose question text and options already exist in the bank are skipped, so re-uploading the same file is safe.</p>
        <div>
            <p class="small fw-semibold text-slate-700 mb-2">Categories and their subjects</p>
            <div class="row g-2">
                @foreach ($categories as $c)
                    <div class="col-md-6">
                        <div class="rounded-3 bg-slate-50 p-3 small h-100">
                            <span class="fw-semibold text-slate-800">{{ $c->name }}</span> <code class="small-xs">{{ $c->slug }}</code>
                            <div class="small-xs text-slate-500 mt-1">{{ $c->subjects->pluck('name')->join(', ') ?: 'No subjects yet' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
