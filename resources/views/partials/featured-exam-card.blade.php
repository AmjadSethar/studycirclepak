{{-- A featured exam (CSS, FPSC, ...) as one card, with its first four tests (mocks first) as small cards inside; the rest are on the exam's own page. Expects $exam with tests loaded. --}}
<div class="sc-card featured-exam overflow-hidden">
    <div class="featured-exam-head d-flex flex-wrap align-items-center gap-3">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <div class="min-w-0 flex-grow-1">
            <h3 class="mb-0 fs-5 fw-bold text-slate-900 lh-sm">{{ $exam->name }}</h3>
            <p class="mt-1 mb-0 small text-slate-500">{{ $exam->organization }} · {{ $exam->tests->count() }} tests</p>
        </div>
        @if ($exam->slug === 'hat')
            <a href="{{ route('hat') }}" class="link-brand small fw-semibold text-nowrap">HAT preparation guide →</a>
        @else
            <a href="{{ route('jobs.show', $exam->slug) }}" class="link-brand small fw-semibold text-nowrap">View all tests &amp; jobs →</a>
        @endif
    </div>
    <div class="row g-3 p-3 p-md-4 pt-md-3 featured-tests-row">
        @foreach ($exam->tests->take(4) as $test)
            <div class="col-12 col-sm-6 col-lg-4 col-xl">
                {{-- Two actions per test: an untimed warm-up, or the test page (rules, then the timed start). --}}
                <div class="featured-test d-flex flex-column h-100">
                    <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }} align-self-start">{{ $test->kind === 'Mock' ? 'Mock Test' : 'Practice' }}</span>
                    {{-- The count is shown below, so a "(100 MCQs)" or "(50)" suffix in the title is dropped here. --}}
                    <a href="{{ route('tests.show', $test->slug) }}" class="d-block mt-2 fw-semibold text-slate-900 lh-sm featured-test-title text-decoration-none">{{ preg_replace('/\s*\(\d+( MCQs)?\)$/', '', $test->title) }}</a>
                    <span class="d-flex gap-3 mt-2 small-xs fw-medium text-slate-500">
                        <span><i class="bi bi-list-check me-1"></i>{{ $test->question_count }} MCQs</span>
                        <span><i class="bi bi-clock me-1"></i>{{ $test->duration_minutes }} min</span>
                    </span>
                    <div class="d-flex gap-2 mt-auto pt-3">
                        <a href="{{ route('tests.practice', [$test->slug, 'count' => min(25, $test->question_count)]) }}" class="btn btn-outline btn-sm flex-fill" title="Untimed, with answers and explanations"><i class="bi bi-lightbulb"></i> Practice</a>
                        <a href="{{ route('tests.show', $test->slug) }}" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-stopwatch"></i> Take test</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
