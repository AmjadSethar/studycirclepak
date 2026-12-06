<div class="d-flex align-items-center gap-3">
    <span class="avatar accent"><i class="bi bi-shield-check"></i></span>
    <div>
        <p class="mb-0 small fw-semibold text-slate-900">{{ auth()->user()?->isAdmin() ? 'Admin Panel' : 'Moderation' }}</p>
        <p class="mb-0 small-xs text-slate-500">StudyCirclePak</p>
    </div>
</div>
