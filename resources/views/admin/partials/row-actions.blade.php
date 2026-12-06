{{-- Edit + delete icon buttons. Params: $modal, $updateUrl, $record (array), $deleteUrl, $deleteMessage, $deleteTitle --}}
<div class="d-flex justify-content-end gap-1">
    <button type="button" class="btn-icon text-slate-500" aria-label="Edit"
            data-modal-edit="#{{ $modal }}" data-action="{{ $updateUrl }}" data-record='@json($record)'>
        <i class="bi bi-pencil"></i>
    </button>
    <form method="POST" action="{{ $deleteUrl }}" data-confirm="{{ $deleteMessage }}" data-confirm-title="{{ $deleteTitle }}" data-confirm-label="Delete" data-no-loading>
        @csrf @method('DELETE')
        <button type="submit" class="btn-icon danger" aria-label="Delete" data-no-loading><i class="bi bi-trash"></i></button>
    </form>
</div>
