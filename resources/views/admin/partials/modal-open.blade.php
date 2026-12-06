{{-- Opening markup for an admin create/edit modal. Close with admin.partials.modal-close.
     Params: $id, $entity (e.g. "Category"), $storeUrl, $defaults (array), $size ('' | 'modal-lg') --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true"
     data-create-title="Add {{ $entity }}" data-edit-title="Edit {{ $entity }}" data-create-label="Create {{ $entity }}"
     @if ($errors->any() && old('_form')) data-reopen="{{ old('_form') }}" @endif>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable {{ $size ?? '' }}">
        <div class="modal-content">
            <form method="POST" action="{{ $storeUrl }}" data-store-url="{{ $storeUrl }}" data-defaults='@json($defaults ?? [])'>
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" name="_form" value="create">
                <div class="modal-header">
                    <h2 class="modal-title">Add {{ $entity }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
