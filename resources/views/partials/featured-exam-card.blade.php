{{-- A featured exam (CSS, FPSC, ...) as one card, with each of its tests as a small card inside. Expects $exam with tests loaded. --}}
<div class="sc-card featured-exam overflow-hidden">
    <div class="featured-exam-head d-flex flex-wrap align-items-center gap-3">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <div class="min-w-0 flex-grow-1">
            <h3 class="mb-0 fs-5 fw-bold text-slate-900 lh-sm">{{ $exam->name }}</h3>
            <p class="mt-1 mb-0 small text-slate-500">{{ $exam->organization }} · {{ $exam->tests->count() }} tests</p>
        </div>
        <a href="{{ route('jobs.show', $exam->slug) }}" class="link-brand small fw-semibold text-nowrap">View all tests &amp; jobs →</a>
    </div>
    <div class="row g-3 p-3 p-md-4 pt-md-3 featured-tests-row">
        @foreach ($exam->tests as $test)
            <div class="col-12 col-sm-6 col-lg-4 col-xl">
                <a href="{{ route('tests.show', $test->slug) }}" class="featured-test d-flex flex-column h-100">
                    <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }} align-self-start">{{ $test->kind === 'Mock' ? 'Mock Test' : 'Practice' }}</span>
                    {{-- The count is shown below, so a "(100 MCQs)" or "(50)" suffix in the title is dropped here. --}}
                    <span class="d-block mt-2 fw-semibold text-slate-900 lh-sm featured-test-title">{{ preg_replace('/\s*\(\d+( MCQs)?\)$/', '', $test->title) }}</span>
                    <span class="d-flex gap-3 mt-2 small-xs fw-medium text-slate-500">
                        <span><i class="bi bi-list-check me-1"></i>{{ $test->question_count }} MCQs</span>
                        <span><i class="bi bi-clock me-1"></i>{{ $test->duration_minutes }} min</span>
                    </span>
                    <span class="featured-test-start mt-auto">Start test <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        @endforeach
    </div>
</div>
