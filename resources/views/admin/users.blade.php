@extends('layouts.admin')

@section('page-title', 'Users')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Users</h1>
        <p class="page-sub">{{ $users->count() }} registered members.</p>
    </div>

    <div class="input-icon" style="max-width: 24rem;">
        <i class="bi bi-search"></i>
        <input class="form-control" placeholder="Search by name or email…" data-filter-table="#usersTable" aria-label="Search users">
    </div>

    <div class="sc-table-wrap">
        <table class="sc-table" id="usersTable">
            <thead><tr><th>User</th><th>Role</th><th>Membership</th><th>Status</th><th>Questions Attempted</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <p class="mb-0 fw-semibold text-slate-800">{{ $user->name }}</p>
                            <p class="mb-0 small-xs text-slate-400">{{ $user->email }}</p>
                        </td>
                        <td><span class="sc-badge {{ $user->role === 'Admin' ? 'accent' : ($user->role === 'Moderator' ? 'brand' : 'neutral') }}">{{ $user->role }}</span></td>
                        <td><span class="sc-badge {{ $user->membership === 'Pro' ? 'accent' : 'neutral' }}">{{ $user->membership }}</span></td>
                        <td><span class="sc-badge {{ $user->status === 'Active' ? 'success' : 'danger' }}">{{ $user->status }}</span></td>
                        <td>{{ Ui::number((int) $user->questions_attempted) }}</td>
                        <td class="text-nowrap">{{ Ui::date($user->joined_at) }}</td>
                        <td class="text-end">
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline" data-no-loading
                                      @if ($user->status === 'Active') data-confirm="{{ $user->name }} will be signed out and won't be able to log in until reactivated." data-confirm-title="Suspend {{ $user->name }}?" data-confirm-label="Suspend" @endif>
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-link p-0 small-xs fw-semibold text-decoration-none {{ $user->status === 'Active' ? 'text-danger' : 'text-success' }}" data-no-loading>
                                        <i class="bi {{ $user->status === 'Active' ? 'bi-shield-slash' : 'bi-shield-check' }}"></i>
                                        {{ $user->status === 'Active' ? 'Suspend' : 'Reactivate' }}
                                    </button>
                                </form>
                            @else
                                <span class="small-xs text-slate-400">You</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
