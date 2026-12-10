@extends('layouts.public')

@section('title', 'Practice Session')
@section('description', 'Answer practice questions with instant feedback.')
@section('noindex', true)

@section('content')
<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-4" style="max-width: 72rem;">
    @if ($questions->isEmpty())
        @include('partials.empty-state', ['icon' => 'journal-x', 'title' => 'No questions available yet', 'description' => 'There are no approved questions in the bank right now. Please check back soon.',
            'action' => '<a href="' . route('practice') . '" class="btn btn-outline btn-md">Back to Practice Setup</a>'])
    @else
    <div class="row g-4">
        <div class="col-lg">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <p class="mb-0 small-xs fw-bold text-uppercase text-brand">{{ $heading }}</p>
                    <h1 class="mb-0 fs-5 fw-extrabold text-slate-900" id="qCounter"></h1>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="timer d-none" id="timer"><i class="bi bi-clock"></i> <span class="t">00:00</span></div>
                    <a href="{{ $exitUrl ?? route('practice') }}" class="btn btn-outline btn-sm" id="btnExit"><i class="bi bi-box-arrow-left"></i> Exit</a>
                </div>
            </div>
            <div class="sc-progress mt-3"><div id="qProgress" style="width: 0"></div></div>

            <div class="sc-card mt-4 p-4 p-sm-5" style="padding: 1.75rem !important;">
                <div class="mb-3 d-flex flex-wrap gap-2" id="qBadges"></div>
                <p class="fs-6 fw-semibold text-slate-900 lh-relaxed mb-0" id="qText" style="font-size: 1.0625rem !important;"></p>
                <div class="option-grid mt-4" id="qOptions"></div>
                <div class="explanation d-none" id="qExplanation"></div>
                <div class="mt-4 pt-3 border-top border-slate-100 d-flex flex-wrap align-items-center gap-3">
                    <button type="button" class="q-action" id="btnBookmark"><i class="bi bi-bookmark"></i> Bookmark</button>
                    <button type="button" class="q-action" data-report><i class="bi bi-flag"></i> Report</button>
                    <button type="button" class="q-action ms-auto" id="btnMark"><i class="bi bi-list-check"></i> <span class="label">Mark for review</span></button>
                </div>
            </div>

            <div class="mt-4 d-flex align-items-center justify-content-between gap-3">
                <button type="button" class="btn btn-outline btn-md" id="btnPrev"><i class="bi bi-chevron-left"></i> Previous</button>
                <button type="button" class="btn btn-primary btn-md" id="btnNext">Next <i class="bi bi-chevron-right"></i></button>
                <button type="button" class="btn btn-primary btn-md d-none btn-submit-quiz" id="btnFinish">Finish Practice</button>
            </div>
        </div>

        <aside class="col-lg-auto d-none d-lg-block" style="width: 280px;">
            <div class="sc-card p-md sticky-aside">
                <p class="small fw-bold text-slate-800 mb-3">Question Navigator</p>
                <div class="qnav"></div>
                <div class="legend">
                    <div><span style="background:#10b981"></span>Answered</div>
                    <div><span style="background:#f59e0b"></span>Marked for review</div>
                    <div><span style="background:var(--slate-200)"></span>Not answered</div>
                </div>
            </div>
        </aside>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    window.QUIZ = {
        mode: 'practice',
        questions: @json($questions),
        title: @json($title),
        testId: null,
        timeLimitSeconds: {{ $timeLimitMinutes * 60 }},
        submitUrl: @json(route('tests.submit')),
        sittingToken: @json($sittingToken ?? null),
        bookmarks: @json(array_keys($bookmarkIds))
    };
</script>
<script src="{{ asset('js/quiz.js') }}?v={{ filemtime(public_path('js/quiz.js')) }}"></script>
@endpush
