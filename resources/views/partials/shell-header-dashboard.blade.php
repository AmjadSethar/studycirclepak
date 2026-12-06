<div class="d-flex align-items-center gap-3 min-w-0">
    <span class="avatar">{{ auth()->user()->initial() }}</span>
    <div class="min-w-0">
        <p class="mb-0 small fw-semibold text-slate-900 text-truncate">{{ auth()->user()->name }}</p>
        <p class="mb-0 small-xs text-slate-500">{{ auth()->user()->membership }} Member</p>
    </div>
</div>
