@extends('layouts.public')

@section('title', 'Frequently Asked Questions')
@section('description', 'Everything you need to know about using StudyCirclePak — practice, mock tests, submissions and more.')

@php
    $faqs = [
        ['Is StudyCirclePak free to use?', 'Yes. StudyCirclePak offers a generous free tier with access to thousands of questions and a limited number of daily practice tests. Upgrading to Pro removes daily limits and unlocks full analytics and the AI Study Assistant.'],
        ['Where do the MCQs come from?', 'Our question bank combines questions curated by the StudyCirclePak team from real past papers with questions submitted by members. Every member-submitted question is reviewed before it becomes publicly visible.'],
        ['Can I contribute my own questions?', 'Absolutely — use the "Submit a Question" page to share a question from a real exam you\'ve taken. Approved submissions help other test-takers and count toward community achievement badges.'],
        ['How are mock tests different from practice tests?', 'Practice tests let you learn at your own pace with instant feedback after every question. Mock tests simulate the real exam — a fixed timer, no answer reveal until you submit, and a full question navigator, just like exam day.'],
        ['How is my performance tracked?', 'Every test you complete updates your subject-wise accuracy, overall score trend, and weak-area detection, all visible from your Dashboard and Performance Analytics page.'],
        ['What is the AI Study Assistant?', 'The AI Study Assistant analyzes your recent test history to highlight your strong and weak subjects, and recommends specific practice sessions and mock tests to help you improve fastest.'],
        ['Can I use StudyCirclePak on my phone?', 'Yes — StudyCirclePak is fully responsive and optimized for one-handed use during practice sessions and mock tests on mobile devices.'],
    ];
@endphp

@section('content')
<div class="container-narrow mx-auto px-3 px-sm-4 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Support', 'title' => 'Frequently Asked Questions', 'description' => 'Everything you need to know about using StudyCirclePak.'])

    <div class="mt-4 d-flex flex-column gap-3" id="faqList">
        @foreach ($faqs as $i => [$q, $a])
            <div class="sc-card q-item {{ $i === 0 ? 'open' : '' }}">
                <button type="button" class="q-head justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                    <span class="small fw-semibold text-slate-900" style="font-size: .9375rem !important;">{{ $q }}</span>
                    <i class="bi bi-chevron-down chev"></i>
                </button>
                <div id="faq{{ $i }}" class="collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqList">
                    <p class="px-4 pb-3 mb-0 small text-slate-500 lh-relaxed">{{ $a }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    // The FAQ uses Bootstrap collapse; keep the chevron state in sync with it.
    $('#faqList').on('show.bs.collapse hide.bs.collapse', '.collapse', function (e) {
        $(this).closest('.q-item').toggleClass('open', e.type === 'show');
    });
</script>
@endpush
