@extends('layouts.public')

@section('title', 'HAT Preparation — HEC Aptitude Test for MS/MPhil & PhD')
@section('description', 'Prepare for the HEC Aptitude Test (HAT) for MS/MPhil and PhD admission: HAT-I to HAT-IV and HAT-General patterns, section syllabus, full-length timed mocks and verbal, analytical and quantitative practice.')

@php
    // HEC "Approved Content Weightages for HEC HAT Regular Streams": 100 MCQs, 120 minutes.
    $categories = [
        ['HAT-I', 'Engineering & Technology, Computer Science, Mathematics, Statistics, Physics', 30, 30, 40, 'hat-i-full-length-mock'],
        ['HAT-II', 'Management Sciences, Business Education', 30, 40, 30, 'hat-ii-full-length-mock'],
        ['HAT-III', 'Arts & Humanities, Social Sciences, Psychology (Clinical & Applied), Law', 40, 35, 25, 'hat-iii-full-length-mock'],
        ['HAT-IV', 'Agriculture & Veterinary Sciences, Biological & Medical Sciences, Physical Sciences', 40, 30, 30, 'hat-iv-full-length-mock'],
        ['HAT-General', 'Religious Studies', 40, 30, 30, 'hat-iv-full-length-mock'],
    ];
    $sections = [
        ['English / Verbal Reasoning', 'bi-chat-square-text', 'tone-brand', 'hat-verbal-reasoning-practice',
            ['Synonyms and antonyms', 'Analogies', 'Sentence completion (one and two blanks)', 'Grammar and error spotting', 'Reading comprehension: main idea, inference, tone']],
        ['Analytical Reasoning', 'bi-diagram-3', 'tone-accent', 'hat-analytical-reasoning-practice',
            ['Linear and circular seating arrangements', 'Grouping and selection puzzles', 'Syllogisms and Venn diagrams', 'Number and letter series, coding', 'Critical reasoning: assumptions and conclusions']],
        ['Quantitative Reasoning', 'bi-calculator', 'tone-emerald', 'hat-quantitative-reasoning-practice',
            ['Percentages, ratios and averages', 'Speed, distance, time and work', 'Algebra, equations and inequalities', 'Geometry and mensuration', 'Data interpretation: tables and charts']],
    ];
    $sessionLinks = [
        ['English', 'english'], ['Verbal reasoning', 'verbal-reasoning'], ['Analytical reasoning', 'analytical-reasoning'], ['Mathematics', 'mathematics'],
    ];
@endphp

@section('content')
<section class="hero">
    <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        <div class="max-w-2xl">
            <p class="eyebrow"><i class="bi bi-mortarboard"></i> MS/MPhil &amp; PhD Admission</p>
            <h1 class="mt-2">HAT Preparation (HEC Aptitude Test)</h1>
            <p class="mt-3 text-slate-600 lh-relaxed">
                The HAT is the Higher Education Commission's aptitude test for admission to MS/MPhil and PhD programmes.
                Find your HAT category, learn what each section asks, and take full-length timed mocks built on HEC's published pattern.
            </p>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <a href="#hat-categories" class="btn btn-primary btn-lg"><i class="bi bi-stopwatch"></i> Pick your HAT mock</a>
                <a href="#hat-mcqs" class="btn btn-outline btn-lg"><i class="bi bi-list-check"></i> HAT practice MCQs</a>
            </div>
        </div>
    </div>
</section>

<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 pb-5 d-flex flex-column gap-5">

    {{-- About the test --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Know your test', 'title' => 'What is the HAT?', 'description' => 'A GRE-style aptitude test run by HEC\'s Educational Testing Council (ETC).'])
        <div class="row g-4 mt-1">
            <div class="col-lg-7">
                <div class="sc-card p-lg h-100">
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li><strong>Who takes it:</strong> graduates with 16 years of education (or equivalent) applying for <strong>MS/MPhil or PhD</strong> admission at HEC-recognised universities. HEC scholarship schemes also ask for it.</li>
                        <li><strong>Format:</strong> <strong>100 MCQs in 120 minutes</strong>, in three sections: English/Verbal, Analytical and Quantitative reasoning.</li>
                        <li><strong>Category:</strong> you sit the HAT category that matches your discipline. The section weights change by category (see the table below).</li>
                        <li><strong>Scores:</strong> under HEC's graduate education policy a HAT (or equivalent GRE-type test) score of at least <strong>50% is needed for MS/MPhil</strong> and <strong>60% for PhD</strong> admission. Universities may set a higher cut-off.</li>
                        <li><strong>Registration:</strong> online on the ETC portal at <a href="https://etc.hec.gov.pk" target="_blank" rel="noopener" class="link-brand small">etc.hec.gov.pk</a>. HEC announces several test dates a year in its test calendar.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icon-tile tone-brand"><i class="bi bi-clock-history"></i></span>
                        <div>
                            <p class="mb-0 fw-bold text-slate-900">72 seconds per question</p>
                            <p class="mb-0 small text-slate-500">100 questions in 120 minutes</p>
                        </div>
                    </div>
                    <p class="mb-0 small text-slate-600">Speed matters as much as knowledge. Our full-length mocks use the same 100 questions in 120 minutes, so you learn to pace yourself before test day.</p>
                    <p class="mb-0 small text-slate-600">The HAT is similar in style to the NTS GAT-General. If you are also preparing for GAT, see our <a href="{{ route('exams.show', 'nts') }}" class="link-brand small">NTS GAT mocks</a>. Applying abroad? See <a href="{{ route('gre') }}" class="link-brand small">GRE preparation</a>.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section id="hat-categories">
        @include('partials.section-heading', ['eyebrow' => 'Find your category', 'title' => 'HAT categories & section weights', 'description' => 'Choose the category for your 16-year degree, then take its mock.'])
        <div class="sc-table-wrap mt-3">
            <table class="sc-table">
                <thead><tr><th>Category</th><th>Disciplines</th><th class="text-end">Verbal</th><th class="text-end">Analytical</th><th class="text-end">Quantitative</th><th></th></tr></thead>
                <tbody>
                    @foreach ($categories as [$name, $disciplines, $v, $a, $q, $mockSlug])
                        <tr>
                            <td class="fw-bold text-slate-900">{{ $name }}</td>
                            <td class="small text-slate-600" style="min-width: 16rem;">{{ $disciplines }}</td>
                            <td class="text-end fw-semibold">{{ $v }}%</td>
                            <td class="text-end fw-semibold">{{ $a }}%</td>
                            <td class="text-end fw-semibold">{{ $q }}%</td>
                            <td class="text-end">
                                @if ($tests->firstWhere('slug', $mockSlug))
                                    <a href="{{ route('tests.show', $mockSlug) }}" class="btn btn-outline btn-sm text-nowrap">Take mock</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-2 mb-0 small-xs text-slate-500">HAT-General uses the same weights as HAT-IV, so both share one mock.</p>
    </section>

    {{-- Sections --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Syllabus', 'title' => 'What each section asks', 'description' => 'Practise one section at a time, then put it together in a full mock.'])
        <div class="row g-4 mt-1">
            @foreach ($sections as [$title, $icon, $tone, $practiceSlug, $topics])
                <div class="col-lg-4">
                    <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-tile {{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                            <h3 class="fs-6 fw-bold text-slate-900 mb-0">{{ $title }}</h3>
                        </div>
                        <ul class="small text-slate-600 mb-0 d-flex flex-column gap-1 ps-3 flex-grow-1">
                            @foreach ($topics as $topic)<li>{{ $topic }}</li>@endforeach
                        </ul>
                        @if ($tests->firstWhere('slug', $practiceSlug))
                            <a href="{{ route('tests.show', $practiceSlug) }}" class="btn btn-outline btn-md w-100">Practise this section</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-semibold text-slate-700">Quick 20-question sessions:</span>
            @foreach ($sessionLinks as [$label, $slug])
                <a href="{{ route('practice.session', ['category' => $slug, 'difficulty' => 'Mixed', 'count' => 20]) }}" rel="nofollow" class="btn btn-outline btn-sm">{{ $label }}</a>
            @endforeach
        </div>
    </section>

    {{-- Practice MCQs --}}
    @if ($questionCounts->sum() > 0)
        <section id="hat-mcqs">
            @include('partials.section-heading', ['eyebrow' => 'Practice MCQs', 'title' => 'HAT practice MCQs', 'description' => Ui::number($questionCounts->sum()) . ' HAT-style questions with answers and explanations. The HAT mocks and practice tests include them in every section.'])
            <div class="row g-4 mt-1">
                @foreach ($sectionLabels as $slug => $label)
                    @continue(($samples[$slug] ?? collect())->isEmpty())
                    <div class="col-md-6">
                        <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <h3 class="fs-6 fw-bold text-slate-900 mb-0">{{ $label }}</h3>
                                <span class="sc-badge neutral">{{ Ui::number($questionCounts[$slug] ?? 0) }} MCQs</span>
                            </div>
                            <ol class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3 flex-grow-1">
                                @foreach ($samples[$slug] as $question)
                                    <li><a href="{{ $question->url() }}" class="link-brand small">{{ Str::limit(Str::afterLast($question->text, "\n"), 110) }}</a></li>
                                @endforeach
                            </ol>
                            <a href="{{ route('mcqs', $slug) }}" class="btn btn-outline btn-sm align-self-start">More {{ strtolower($label) }} MCQs</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Tests --}}
    @if ($tests->isNotEmpty())
        <section>
            @include('partials.section-heading', ['eyebrow' => 'Test yourself', 'title' => 'HAT mock & practice tests', 'description' => 'Timed mocks simulate exam day. Practice sets give instant feedback after every question.'])
            <div class="row g-4 mt-1">
                @foreach ($tests as $test)<div class="col-12 col-sm-6 col-lg-4">@include('partials.test-card')</div>@endforeach
            </div>
        </section>
    @endif

    {{-- Tips --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Strategy', 'title' => 'Preparation tips'])
        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">Before the test</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>Check your category first. A HAT-I candidate needs more maths (40%); a HAT-III candidate needs more English (40%).</li>
                        <li>Learn 10–15 new words a day with their synonyms and antonyms. Vocabulary decides most verbal questions.</li>
                        <li>Revise school maths: percentages, ratios, averages, speed and work, and basic algebra. The quantitative section is not advanced, but it is fast.</li>
                        <li>For analytical puzzles, practise drawing a quick diagram or table for every seating or grouping question.</li>
                        <li>Take at least three full-length timed mocks, and read the explanation for every question you get wrong.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">On test day</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>Do the questions you can answer quickly first, and come back to long puzzles at the end.</li>
                        <li>Don't spend more than two minutes on any single question.</li>
                        <li>Answer every question unless your test notice says wrong answers are penalised.</li>
                        <li>Calculators and phones are not allowed, so practise mental arithmetic and rough working on paper.</li>
                        <li>Carry your original CNIC and the admit card from the ETC portal.</li>
                    </ul>
                </div>
            </div>
        </div>
        <p class="mt-3 mb-0 small-xs text-slate-500"><i class="bi bi-info-circle"></i> Section weights are from HEC's approved HAT content weightages. Fees, dates and score rules can change, so always confirm the latest details on the official <a href="https://www.hec.gov.pk/english/services/students/etc/Pages/default.aspx" target="_blank" rel="noopener" class="link-brand small-xs">HEC ETC website</a> before your test.</p>
    </section>
</div>
@endsection
