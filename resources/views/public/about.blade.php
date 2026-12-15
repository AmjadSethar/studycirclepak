@extends('layouts.public')

@section('title', 'About Us')
@section('description', 'StudyCirclePak is an online preparation portal for government jobs, private jobs, entry tests and competitive exams, built by test takers for test takers.')

@section('content')
<div class="hero">
    <div class="mx-auto px-3 px-sm-4 py-5 text-center" style="max-width: 56rem;">
        <p class="eyebrow mt-4">About StudyCirclePak</p>
        <h1 class="mt-2 fs-1 fw-extrabold tracking-tight text-slate-900">Your preparation partner for every assessment</h1>
        <p class="mx-auto mt-3 text-slate-600 lh-relaxed max-w-2xl mb-4">
            StudyCirclePak is an online preparation portal built for people preparing for government jobs, private sector roles, entry tests and competitive exams. We bring together a large MCQ repository built with our community, realistic mock tests, and detailed performance analytics, all in one modern platform.
        </p>
    </div>
</div>

<div class="mx-auto px-3 px-sm-4 px-lg-5 py-5" style="max-width: 72rem;">
    @include('partials.section-heading', ['eyebrow' => 'Our story', 'title' => 'Built by test takers, for test takers'])
    <p class="mt-3 text-slate-600 lh-relaxed" style="max-width: 48rem;">
        StudyCirclePak started as a small collection of past paper questions shared between friends preparing for government recruitment tests. As the collection grew, so did the need for a proper platform: one with realistic timed tests, subject wise analytics, and a way for the community to keep contributing new questions. Today, StudyCirclePak supports preparation for government, banking, police, teaching, IT, engineering, medical and university admission tests, all reviewed and curated by our team.
    </p>
    <div class="row g-4 mt-4">
        @foreach ([
            ['bullseye', 'Focused Preparation', 'Every feature is built around one goal: helping you walk into your exam confident and ready.'],
            ['journal-check', 'Quality Content', 'Every question is reviewed for accuracy before it reaches the public question bank.'],
            ['people', 'Community Driven', 'Members can submit questions from their own preparation; every submission is reviewed before it goes live.'],
            ['award', 'Real Results', 'From government recruitment to university entry tests, StudyCirclePak members prepare and succeed.'],
        ] as [$icon, $title, $desc])
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="sc-card h-100" style="padding: 1.5rem;">
                    <span class="icon-tile tone-brand"><i class="bi bi-{{ $icon }}"></i></span>
                    <h3 class="mt-3 mb-0 fs-6 fw-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="stats-band py-5">
    <div class="mx-auto px-3 px-sm-4 px-lg-5" style="max-width: 72rem;">
        <div class="row g-4 text-center">
            @php
                $qCount = \App\Models\Question::approved()->count();
                $stats = [
                    ['journal-check', ($qCount >= 1000 ? number_format(floor($qCount / 1000)) . 'k+' : $qCount), 'Questions'],
                    ['bullseye', \App\Models\PracticeTest::count(), 'Practice Tests'],
                    ['unlock', 'Free', 'To Practice'],
                    ['award', \App\Models\Category::count(), 'Categories'],
                ];
            @endphp
            @foreach ($stats as [$icon, $value, $label])
                <div class="col-6 col-sm-3 stat-counter d-flex flex-column align-items-center gap-2">
                    <span class="icon-tile"><i class="bi bi-{{ $icon }}"></i></span>
                    <span class="v">{{ $value }}</span><span class="l">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
