@extends('layouts.admin')

@section('page-title', 'Categories')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Categories</h1>
            <p class="page-sub">{{ $categories->count() }} categories in the question bank.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-modal-create="#categoryModal"><i class="bi bi-plus-lg"></i> Add Category</button>
    </div>

    <div class="sc-table-wrap">
        <table class="sc-table">
            <thead><tr><th>Category</th><th>Slug</th><th>Questions</th><th>Tests</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="icon-tile xs {{ Ui::colorTone($category->color) }}"><i class="bi {{ Ui::icon($category->icon) }}"></i></span>
                                <span class="fw-semibold text-slate-800">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="text-slate-400">/{{ $category->slug }}</td>
                        <td>{{ Ui::number($category->question_count) }}</td>
                        <td>{{ $category->test_count }}</td>
                        <td>
                            @include('admin.partials.row-actions', [
                                'modal' => 'categoryModal',
                                'updateUrl' => route('admin.categories.update', $category),
                                'record' => $category->only(['name', 'slug', 'description', 'icon', 'color']),
                                'deleteUrl' => route('admin.categories.destroy', $category),
                                'deleteTitle' => 'Delete category?',
                                'deleteMessage' => "This will permanently remove \"{$category->name}\". Categories with existing questions or tests can't be deleted.",
                            ])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('admin.partials.modal-open', ['id' => 'categoryModal', 'entity' => 'Category', 'storeUrl' => route('admin.categories.store'), 'defaults' => ['icon' => 'Globe2', 'color' => 'blue']])
    <div>
        <label class="form-label" for="cat-name">Name</label>
        <input class="form-control" id="cat-name" name="name" required value="{{ old('name') }}">
    </div>
    <div>
        <label class="form-label" for="cat-slug">Slug</label>
        <input class="form-control" id="cat-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Lowercase letters, numbers and hyphens" value="{{ old('slug') }}">
    </div>
    <div>
        <label class="form-label" for="cat-description">Description</label>
        <textarea class="form-control" id="cat-description" name="description" rows="3" required>{{ old('description') }}</textarea>
    </div>
    <div class="row g-3">
        <div class="col-6">
            <label class="form-label" for="cat-icon">Icon</label>
            <select class="form-select" id="cat-icon" name="icon">
                @foreach (array_keys(Ui::ICONS) as $name)<option value="{{ $name }}" @selected(old('icon', 'Globe2') === $name)>{{ $name }}</option>@endforeach
            </select>
        </div>
        <div class="col-6">
            <label class="form-label" for="cat-color">Color</label>
            <select class="form-select" id="cat-color" name="color">
                @foreach (Ui::COLORS as $c)<option value="{{ $c }}" @selected(old('color', 'blue') === $c)>{{ $c }}</option>@endforeach
            </select>
        </div>
    </div>
@include('admin.partials.modal-close')
@endsection
