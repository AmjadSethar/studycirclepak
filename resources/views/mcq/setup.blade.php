@extends('layouts.public')

@section('title', 'Practice Mode')
@section('description', 'Configure a custom practice session by category, difficulty and question count, or jump straight in with a quick warm-up.')

@php $subjectMap = $categories->mapWithKeys(fn ($c) => [$c->slug => $c->subjects->pluck('name')]); @endphp

@section('content')
<div class="container-narrow mx-auto px-3 px-sm-4 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Practice Mode', 'title' => 'Configure your practice session',
        'description' => 'Choose a category, difficulty and question count — StudyCirclePak will build a session for you instantly.'])

    <form method="GET" action="{{ route('practice.session') }}" class="sc-card p-lg mt-4" id="setupForm" data-no-loading>
        <div class="row g-4">
            <div class="col-sm-6">
                <label class="form-label" for="setupCategory">Category</label>
                <select class="form-select" id="setupCategory" name="category">
                    <option value="">All Categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->slug }}" @selected($categorySlug === $c->slug)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="setupSubject">Subject</label>
                <select class="form-select" id="setupSubject" name="subject" data-subjects-for="#setupCategory" data-subjects='@json($subjectMap)' data-current="{{ $subject }}">
                    <option value="">All Subjects</option>
                </select>
            </div>
        </div>
        @if ($subject !== '' && $categorySlug === '')
            {{-- Arrived from "Practice weak areas" with only a subject — keep it even though no category is chosen. --}}
            <input type="hidden" name="subject" value="{{ $subject }}" id="subjectOnly">
            <p class="mt-2 mb-0 small-xs text-slate-500">Practicing subject: <strong>{{ $subject }}</strong></p>
        @endif

        <div class="mt-4">
            <p class="form-label">Difficulty</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach (['Easy', 'Medium', 'Hard', 'Mixed'] as $d)
                    <input type="radio" class="btn-check" name="difficulty" id="diff{{ $d }}" value="{{ $d }}" @checked($d === 'Mixed')>
                    <label class="choice-btn" for="diff{{ $d }}">{{ $d }}</label>
                @endforeach
            </div>
        </div>

        <div class="mt-4">
            <p class="form-label"><i class="bi bi-layers"></i> Number of Questions</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach ([10, 20, 50, 100] as $n)
                    <input type="radio" class="btn-check" name="count" id="count{{ $n }}" value="{{ $n }}" @checked($n === 20)>
                    <label class="choice-btn" for="count{{ $n }}">{{ $n }} Questions</label>
                @endforeach
            </div>
        </div>

        <div class="mt-4 d-flex align-items-center justify-content-between rounded-xl bg-slate-50 p-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-stopwatch text-slate-500"></i>
                <div>
                    <p class="mb-0 small fw-semibold text-slate-800">Set a time limit</p>
                    <p class="mb-0 small-xs text-slate-500">Practice under exam-like time pressure.</p>
                </div>
            </div>
            <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" id="timedSwitch" aria-label="Set a time limit"></div>
        </div>
        <div class="mt-3 d-none" id="timeLimitBox">
            <label class="form-label" for="timeLimit">Time limit (minutes)</label>
            <select class="form-select" id="timeLimit" name="time" disabled>
                @foreach ([10, 15, 20, 30, 45, 60] as $m)
                    <option value="{{ $m }}" @selected($m === 15)>{{ $m }} minutes</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4"><i class="bi bi-stars"></i> Start Practicing</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('#timedSwitch').on('change', function () {
        $('#timeLimitBox').toggleClass('d-none', !this.checked);
        $('#timeLimit').prop('disabled', !this.checked);
    });
    // Once a category is picked, the dropdown owns the subject value.
    $('#setupCategory').on('change', function () { $('#subjectOnly').remove(); });
    // Don't send empty params.
    $('#setupForm').on('submit', function () {
        $(this).find('select, input[type=hidden]').each(function () { if (!$(this).val()) $(this).prop('disabled', true); });
    });
</script>
@endpush
