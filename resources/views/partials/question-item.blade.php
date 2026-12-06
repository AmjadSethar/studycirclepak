{{-- Expandable MCQ card: answer any option to reveal the explanation. Needs $question, $index; $bookmarkIds comes from a view composer. --}}
@php $saved = isset($bookmarkIds[$question->id]); @endphp
<div class="sc-card q-item open" data-correct="{{ $question->correct_answer }}">
    <button type="button" class="q-head">
        <span class="q-num">{{ $index }}</span>
        <div class="flex-grow-1">
            <p class="q-text">{{ $question->text }}</p>
            <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                <span class="sc-badge brand">{{ $question->category->name }}</span>
                <span class="sc-badge neutral">{{ $question->subject }}</span>
                <span class="sc-badge {{ Ui::difficultyTone($question->difficulty) }}">{{ $question->difficulty }}</span>
                <span class="small-xs text-slate-400">{{ $question->source }} · {{ $question->year }}</span>
            </div>
        </div>
        <i class="bi bi-chevron-down chev mt-1"></i>
    </button>
    <div class="q-body">
        <div class="option-grid two">
            @foreach ($question->options() as $key => $text)
                <button type="button" class="option-btn" data-key="{{ $key }}"><span class="key">{{ $key }}</span><span class="flex-grow-1">{{ $text }}</span></button>
            @endforeach
        </div>
        <div class="explanation d-none">
            <div class="verdict"></div>
            <div class="d-flex gap-2 mt-3">
                <i class="bi bi-lightbulb text-amber"></i>
                <p class="mb-0 text-slate-600 lh-relaxed">{{ $question->explanation }}</p>
            </div>
        </div>
        <div class="q-actions">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="q-action {{ $saved ? 'on' : '' }}" data-bookmark="{{ $question->id }}">
                    <i class="bi {{ $saved ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i> <span class="label">{{ $saved ? 'Saved' : 'Save' }}</span>
                </button>
                <button type="button" class="q-action" data-report="{{ $question->id }}"><i class="bi bi-flag"></i> Report</button>
                <a href="{{ $question->url() }}" class="q-action text-decoration-none"><i class="bi bi-link-45deg"></i> Open</a>
            </div>
            <a href="{{ route('practice', ['category' => $question->category->slug, 'subject' => $question->subject]) }}" class="small-xs fw-semibold text-brand">Practice more like this →</a>
        </div>
    </div>
</div>
