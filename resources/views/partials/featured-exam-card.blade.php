{{-- A featured exam (CSS, FPSC, ...) as a simple clickable card, styled like the Popular Exams cards. Its tests are listed on the exam's own page.
     Expects $exam with tests_count and mock_tests_count (see HomeController). --}}
<a href="{{ $exam->slug === 'hat' ? route('hat') : route('jobs.show', $exam->slug) }}" class="sc-card sc-card-link p-md h-100">
    <div class="d-flex align-items-start justify-content-between">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <i class="bi bi-arrow-up-right text-slate-400 small"></i>
    </div>
    <div class="mt-3 mb-0 fs-6 fw-bold text-slate-900 hover-brand">{{ $exam->name }}</div>
    <p class="mt-1 mb-0 small-xs fw-semibold text-uppercase text-slate-400" style="letter-spacing:.03em">{{ $exam->organization }}</p>
    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed line-clamp-2">{{ $exam->description }}</p>
    <div class="mt-auto pt-3 d-flex align-items-center justify-content-between small-xs fw-semibold text-slate-500">
        <span><i class="bi bi-journal-check"></i> {{ $exam->tests_count }} {{ Str::plural('Test', $exam->tests_count) }}</span>
        <span>{{ $exam->mock_tests_count }} {{ Str::plural('Mock', $exam->mock_tests_count) }}</span>
    </div>
</a>
