@extends('layouts.admin')

@section('page-title', 'Subjects')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Subjects</h1>
            <p class="page-sub">{{ $subjects->count() }} subjects {{ $categorySlug ? 'in this category' : 'across all categories' }}.</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" data-no-loading>
                <select name="category" class="form-select" data-autosubmit aria-label="Filter by category" style="min-height: 2.25rem; max-width: 200px;">
                    <option value="">All Categories</option>
                    @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected($categorySlug === $c->slug)>{{ $c->name }}</option>@endforeach
                </select>
            </form>
            <button type="button" class="btn btn-primary btn-sm" data-modal-create="#subjectModal" @disabled($categories->isEmpty())><i class="bi bi-plus-lg"></i> Add Subject</button>
        </div>
    </div>

    <div class="sc-table-wrap">
        <table class="sc-table">
            <thead><tr><th>Subject</th><th>Category</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($subjects as $subject)
                    <tr>
                        <td class="fw-semibold text-slate-800">{{ $subject->name }}</td>
                        <td>{{ $subject->category->name }}</td>
                        <td class="text-slate-400">/{{ $subject->slug }}</td>
                        <td>
                            @include('admin.partials.row-actions', [
                                'modal' => 'subjectModal',
                                'updateUrl' => route('admin.subjects.update', $subject),
                                'record' => $subject->only(['category_id', 'name', 'slug']),
                                'deleteUrl' => route('admin.subjects.destroy', $subject),
                                'deleteTitle' => 'Delete subject?',
                                'deleteMessage' => "This will permanently remove \"{$subject->name}\".",
                            ])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-slate-400 py-4">No subjects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('admin.partials.modal-open', ['id' => 'subjectModal', 'entity' => 'Subject', 'storeUrl' => route('admin.subjects.store'), 'defaults' => ['category_id' => $categories->first()?->id]])
    <div>
        <label class="form-label" for="subj-category">Category</label>
        <select class="form-select" id="subj-category" name="category_id" required>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="subj-name">Name</label>
        <input class="form-control" id="subj-name" name="name" required value="{{ old('name') }}">
    </div>
    <div>
        <label class="form-label" for="subj-slug">Slug</label>
        <input class="form-control" id="subj-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Lowercase letters, numbers and hyphens" value="{{ old('slug') }}">
    </div>
@include('admin.partials.modal-close')
@endsection
