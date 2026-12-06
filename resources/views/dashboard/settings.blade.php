@extends('layouts.dashboard')

@section('page-title', 'Account Settings')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Account Settings</h1>
        <p class="page-sub">Manage your password, notifications and account.</p>
    </div>

    <form method="POST" action="{{ route('dashboard.password.update') }}" class="sc-card p-lg d-flex flex-column gap-3">
        @csrf @method('PUT')
        <h2 class="small fw-bold text-slate-800 mb-0">Change Password</h2>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="current-password">Current password</label>
                <input class="form-control" id="current-password" name="current_password" type="password" required autocomplete="current-password">
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="new-password">New password</label>
                <input class="form-control" id="new-password" name="new_password" type="password" required minlength="8" autocomplete="new-password" aria-describedby="passwordHelp">
                <p class="form-text small-xs text-slate-400 mb-0" id="passwordHelp">At least 8 characters, with letters and numbers.</p>
            </div>
        </div>
        <div><button type="submit" class="btn btn-primary btn-md">Update Password</button></div>
    </form>

    {{-- Notification preferences are UI-only in this version (as in the original app); they aren't saved yet. --}}
    <div class="sc-card p-lg">
        <h2 class="small fw-bold text-slate-800">Notification Preferences</h2>
        <div class="mt-2 divide-y">
            @foreach ([
                ['Daily practice reminder', "A gentle nudge if you haven't practiced today.", true],
                ['Weekly performance digest', 'A summary of your progress every Monday.', true],
                ['New badge notifications', 'Get notified the moment you unlock a badge.', true],
                ['Product updates', 'Occasional emails about new StudyCirclePak features.', false],
            ] as $i => [$label, $desc, $on])
                <div class="d-flex align-items-center justify-content-between gap-3 py-3">
                    <div>
                        <p class="mb-0 small fw-semibold text-slate-800">{{ $label }}</p>
                        <p class="mb-0 small-xs text-slate-500">{{ $desc }}</p>
                    </div>
                    <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" @checked($on) aria-label="{{ $label }}"></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="sc-card p-lg" style="border-color: #ffe4e6;">
        <h2 class="small fw-bold text-danger">Danger Zone</h2>
        <p class="mt-1 small text-slate-500">Permanently delete your account and all associated data. This cannot be undone.</p>
        <form method="POST" action="{{ route('dashboard.account.destroy') }}"
              data-confirm="This will permanently delete your account, test history and saved questions. This action cannot be undone."
              data-confirm-title="Delete your account?" data-confirm-label="Delete Account">
            @csrf @method('DELETE')
            <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-2 mt-2" style="max-width: 32rem;">
                <div class="flex-grow-1">
                    <label class="form-label small" for="delete-password">Confirm with your password</label>
                    <input class="form-control @error('password') is-invalid @enderror" id="delete-password" name="password" type="password" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-danger btn-md">Delete Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
