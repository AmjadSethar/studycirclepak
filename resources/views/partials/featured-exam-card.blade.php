{{-- A featured exam (CSS, FPSC, ...) with its practice and mock tests listed inside. Expects $exam with tests loaded. --}}
<div class="sc-card sc-card-hover p-md d-flex flex-column h-100">
    <div class="d-flex align-items-center gap-3">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <div class="min-w-0">
            <h3 class="mb-0 fs-6 fw-bold text-slate-900 lh-sm">{{ $exam->name }}</h3>
            <p class="mt-1 mb-0 small-xs fw-semibold text-uppercase text-slate-400" style="letter-spacing:.03em">{{ $exam->organization }}</p>
        </div>
    </div>
    <ul class="list-unstyled mt-3 mb-0 featured-exam-tests">
        @foreach ($exam->tests as $test)
            <li>
                <a href="{{ route('tests.show', $test->slug) }}" class="featured-exam-test">
                    <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }} flex-shrink-0">{{ $test->kind === 'Mock' ? 'Mock' : 'Practice' }}</span>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-block small fw-semibold text-slate-900 lh-sm">{{ $test->title }}</span>
                        <span class="d-block small-xs text-slate-500 mt-1"><i class="bi bi-list-check me-1"></i>{{ $test->question_count }} MCQs · <i class="bi bi-clock me-1"></i>{{ $test->duration_minutes }} min</span>
                    </span>
                    <i class="bi bi-chevron-right text-slate-400 small"></i>
                </a>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('jobs.show', $exam->slug) }}" class="link-brand mt-auto" style="padding-top: 1rem">View all tests &amp; jobs →</a>
</div>
