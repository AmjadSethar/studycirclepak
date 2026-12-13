{{-- "Study Insight" card. Needs $strongSubjects, $weakSubjects, $hasActivity, $recommendedTests. --}}
@php
    $strong = $strongSubjects[0] ?? null;
    $weak = $weakSubjects[0] ?? null;
    $recommended = $starterTest ?? $recommendedTests->first();
    $insight = ! $hasActivity
        ? 'Take your first test to unlock personalized AI insights about your strengths and weak areas.'
        : ($weak
            ? ($strong
                ? "You're performing well in {$strong}, but your {$weak} accuracy has dropped over recent tests."
                : "Your {$weak} accuracy has dropped over your recent tests — a short focused session should help.")
            : 'Your performance has been consistently strong across every subject. Keep up the streak!');
@endphp
<div class="insight-card">
    <div class="d-flex align-items-center gap-2">
        <span class="icon-tile xs tone-white"><i class="bi bi-stars"></i></span>
        <p class="mb-0 small fw-bold text-accent">Study Insight</p>
    </div>
    <p class="mt-3 mb-0 small lh-relaxed text-slate-700">{{ $insight }}</p>
    @if ($weak || $recommended)
        <div class="mt-3 d-flex flex-column flex-sm-row gap-2">
            @if ($weak)
                <a href="{{ route('practice', ['subject' => $weak]) }}" class="insight-link">Practice "{{ $weak }}" <i class="bi bi-arrow-right text-accent"></i></a>
            @endif
            @if ($recommended)
                <a href="{{ route('tests.show', $recommended->slug) }}" class="insight-link">Take "{{ $recommended->title }}" <i class="bi bi-arrow-right text-brand"></i></a>
            @endif
        </div>
    @endif
</div>
