{{-- Full-screen timed test (no site navbar), like the original /tests/:slug/take route. --}}
@extends('layouts.base')

@section('title', $test->title)
@section('description', 'Timed test in progress.')
@section('noindex', true)

@section('body')
<div class="min-vh-100 bg-slate-50 pb-5">
    <header class="take-header">
        <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="icon-tile xs tone-solid"><i class="bi bi-mortarboard"></i></span>
                <div>
                    <p class="mb-0 small-xs fw-semibold text-slate-400">StudyCirclePak</p>
                    <h1 class="mb-0 small fw-bold text-slate-900">{{ $test->title }}</h1>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="sc-badge neutral" id="answeredBadge"></span>
                <div class="timer d-none" id="timer"><i class="bi bi-clock"></i> <span class="t">00:00</span></div>
                <a href="{{ route('tests.show', $test->slug) }}" class="btn btn-outline btn-sm" id="btnExit"><i class="bi bi-box-arrow-left"></i> Exit</a>
            </div>
        </div>
    </header>

    <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-4">
        @if ($questions->isEmpty())
            @include('partials.empty-state', ['icon' => 'journal-x', 'title' => 'No questions available for this test yet', 'description' => 'Please check back soon.',
                'action' => '<a href="' . route('tests.show', $test->slug) . '" class="btn btn-outline btn-md">Back to test</a>'])
        @else
        <div class="row g-4">
            <div class="col-lg">
                <p class="small fw-semibold text-slate-500 mb-0" id="qCounter"></p>
                <div class="sc-card mt-3" style="padding: 1.75rem;">
                    <div id="qBadges"></div>
                    <p class="fw-semibold text-slate-900 lh-relaxed mb-0" id="qText" style="font-size: 1.0625rem;"></p>
                    <div class="option-grid mt-4" id="qOptions"></div>
                    <div class="d-none" id="qExplanation"></div>
                </div>
                <div class="mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <button type="button" class="btn btn-outline btn-md" id="btnPrev">Previous</button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline btn-md" id="btnMark"><span class="label">Mark for Review</span></button>
                        <button type="button" class="btn btn-primary btn-md" id="btnNext">Next</button>
                        <button type="button" class="btn btn-danger btn-md d-none btn-open-submit btn-submit-quiz" id="btnFinish">Submit Test</button>
                    </div>
                </div>
            </div>
            <aside class="col-lg-auto" style="max-width: 100%; width: 300px;">
                <div class="sc-card p-md sticky-aside">
                    <p class="small fw-bold text-slate-800 mb-3">Question Navigator</p>
                    <div class="qnav"></div>
                    <div class="legend">
                        <div><span style="background:#10b981"></span>Answered</div>
                        <div><span style="background:#f59e0b"></span>Marked for review</div>
                        <div><span style="background:var(--slate-200)"></span>Not answered</div>
                    </div>
                    <button type="button" class="btn btn-danger btn-md w-100 mt-3 btn-open-submit btn-submit-quiz">Submit Test</button>
                </div>
            </aside>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="submitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4">
                <h2 class="modal-title mb-2">Submit test?</h2>
                <p class="small text-slate-500 mb-4" id="submitMessage"></p>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline btn-md" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger btn-md" id="confirmSubmit">Submit Test</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.QUIZ = {
        mode: 'test',
        questions: @json($questions),
        title: @json($test->title),
        testId: {{ $test->id }},
        timeLimitSeconds: {{ $test->duration_minutes * 60 }},
        submitUrl: @json(route('tests.submit')),
        sittingToken: @json($sittingToken ?? null),
        bookmarks: []
    };
</script>
<script src="{{ asset('js/quiz.js') }}?v={{ filemtime(public_path('js/quiz.js')) }}"></script>
@endpush
