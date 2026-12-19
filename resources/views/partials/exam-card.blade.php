<a href="{{ $exam->url() }}" class="sc-card sc-card-link p-md">
    <div class="d-flex align-items-start justify-content-between">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <i class="bi bi-arrow-up-right text-slate-400 small"></i>
    </div>
    <div class="mt-3 mb-0 fs-6 fw-bold text-slate-900 hover-brand">{{ $exam->name }}</div>
    <p class="mt-1 mb-0 small-xs fw-semibold text-uppercase text-slate-400" style="letter-spacing:.03em">{{ $exam->organization }}</p>
    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed line-clamp-2">{{ $exam->description }}</p>
    <div class="mt-auto pt-3 d-flex align-items-center justify-content-between small-xs fw-semibold text-slate-500">
        @php $openJobs = $exam->hasJobs() ? $exam->openJobsCount() : 0; @endphp
        @if ($openJobs > 0)
            <span>{{ $openJobs }} Open {{ $openJobs === 1 ? 'Job' : 'Jobs' }}</span>
        @else
            <span><i class="bi bi-journal-check"></i> {{ isset($exam->tests_count) ? $exam->tests_count . ' ' . ($exam->tests_count === 1 ? 'test' : 'tests') : 'Exam preparation' }}</span>
        @endif
        <span><i class="bi bi-people"></i> {{ $exam->applicants }}</span>
    </div>
</a>
