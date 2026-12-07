<div class="sc-card sc-card-hover p-md d-flex flex-column h-100">
    <div class="d-flex align-items-start justify-content-between gap-2">
        <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }}">{{ $test->kind === 'Mock' ? 'Mock Test' : 'Practice' }}</span>
        <span class="sc-badge {{ Ui::difficultyTone($test->difficulty) }}">{{ $test->difficulty }}</span>
    </div>
    <div class="mt-3 mb-0 fs-6 fw-bold text-slate-900 lh-sm">{{ $test->title }}</div>
    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed line-clamp-2">{{ $test->description }}</p>
    <div class="row g-0 row-gap-2 mt-3 small-xs fw-medium text-slate-500">
        <div class="col-6"><i class="bi bi-list-check me-1"></i>{{ $test->question_count }} Questions</div>
        <div class="col-6"><i class="bi bi-clock me-1"></i>{{ $test->duration_minutes }} min</div>
        <div class="col-6"><i class="bi bi-people me-1"></i>{{ Ui::number($test->attempts) }} attempts</div>
        <div class="col-6"><i class="bi bi-star-fill me-1 text-amber"></i>{{ number_format($test->rating, 1) }}</div>
    </div>
    <a href="{{ route('tests.show', $test->slug) }}" class="btn btn-primary btn-md w-100 mt-auto" style="margin-top: 1.25rem !important;">Start Test</a>
</div>
