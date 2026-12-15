{{-- A featured exam (CSS, FPSC, ...) as one compact card listing its first four tests (mocks first); the rest are on the exam's own page. Expects $exam with tests loaded. --}}
@php $allUrl = $exam->slug === 'hat' ? route('hat') : route('jobs.show', $exam->slug); @endphp
<div class="sc-card featured-exam h-100 d-flex flex-column">
    <div class="d-flex align-items-center gap-3 featured-exam-head">
        <span class="icon-tile tone-accent"><i class="bi {{ Ui::icon($exam->icon) }}"></i></span>
        <div class="min-w-0">
            <h3 class="mb-0 fs-6 fw-bold text-slate-900 lh-sm">{{ $exam->name }}</h3>
            <p class="mt-1 mb-0 small-xs text-slate-500">{{ $exam->tests->count() }} {{ Str::plural('test', $exam->tests->count()) }}</p>
        </div>
    </div>
    <ul class="list-unstyled mb-0 featured-test-list flex-grow-1">
        @foreach ($exam->tests->take(4) as $test)
            <li class="featured-test-row">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span class="sc-badge {{ $test->kind === 'Mock' ? 'accent' : 'brand' }} flex-shrink-0">{{ $test->kind === 'Mock' ? 'Mock' : 'Practice' }}</span>
                    {{-- The count is shown below, so a "(100 MCQs)" or "(50)" suffix in the title is dropped here. --}}
                    <a href="{{ route('tests.show', $test->slug) }}" class="fw-semibold text-slate-900 text-decoration-none featured-test-title text-truncate">{{ preg_replace('/\s*\(\d+( MCQs)?\)$/', '', $test->title) }}</a>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-2 mt-1">
                    <span class="small-xs fw-medium text-slate-500">{{ $test->question_count }} MCQs · {{ $test->duration_minutes }} min</span>
                    {{-- Two actions per test: an untimed warm-up, or the test page (rules, then the timed start). --}}
                    <span class="d-flex gap-3 small-xs fw-semibold text-nowrap">
                        <a href="{{ route('tests.practice', [$test->slug, 'count' => min(25, $test->question_count)]) }}" class="link-brand" title="Untimed, with answers and explanations">Practice</a>
                        <a href="{{ route('tests.show', $test->slug) }}" class="link-brand">Take test →</a>
                    </span>
                </div>
            </li>
        @endforeach
    </ul>
    <a href="{{ $allUrl }}" class="featured-exam-foot link-brand small fw-semibold">
        {{ $exam->slug === 'hat' ? 'HAT preparation guide' : 'View all ' . $exam->shortName() . ' tests' }} →
    </a>
</div>
