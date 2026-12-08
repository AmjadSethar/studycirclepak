@extends('layouts.admin')

@section('page-title', 'Contact Messages')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Contact Messages</h1>
            <p class="page-sub">Messages sent through the contact form. {{ $newCount }} new.</p>
        </div>
        <form method="GET" action="{{ route('admin.messages') }}" data-no-loading>
            <select name="status" class="form-select" data-autosubmit aria-label="Filter by status" style="max-width: 200px;">
                @foreach (\App\Models\ContactMessage::STATUSES as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
            </select>
        </form>
    </div>

    @if ($messages->isEmpty())
        @include('partials.empty-state', ['icon' => 'envelope', 'title' => 'Nothing here', 'description' => "No {$status} messages right now."])
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($messages as $m)
                <div class="sc-card p-md">
                    <div class="d-flex flex-wrap align-items-center gap-2 small-xs text-slate-500">
                        <span class="fw-semibold text-slate-700">{{ $m->name }}</span>
                        <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                        @if ($m->user)<span class="sc-badge brand">Registered user</span>@endif
                        <span class="dot"></span>
                        <span title="{{ $m->created_at }}">{{ Ui::relative($m->created_at) }}</span>
                    </div>
                    <p class="mt-3 mb-2 small fw-semibold text-slate-900">{{ $m->subject }}</p>
                    <div class="rounded-3 bg-slate-50 p-3 small text-slate-600" style="white-space: pre-line;">{{ $m->message }}</div>

                    <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
                        <a href="mailto:{{ $m->email }}?subject={{ rawurlencode('Re: ' . $m->subject) }}" class="btn btn-outline btn-sm"><i class="bi bi-reply"></i> Reply by email</a>
                        <form method="POST" action="{{ route('admin.messages.update', $m) }}" class="d-flex flex-wrap gap-2 ms-sm-auto">
                            @csrf @method('PATCH')
                            @foreach (\App\Models\ContactMessage::STATUSES as $s)
                                @continue($s === $m->status)
                                <button type="submit" name="status" value="{{ $s }}" class="btn {{ $s === 'Replied' ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $s === 'New' ? 'Mark as new' : "Mark {$s}" }}</button>
                            @endforeach
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Delete this message permanently?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $messages->links() }}</div>
    @endif
</div>
@endsection
