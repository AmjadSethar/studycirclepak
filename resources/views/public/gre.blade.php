@extends('layouts.public')

@section('title', 'GRE Preparation — Verbal & Quantitative Practice and Mock Tests')
@section('description', 'Prepare for the GRE General Test for master\'s and PhD admission abroad: the current test format, question types, scoring, timed Verbal and Quantitative mocks and GRE-style practice MCQs with explanations.')

@php
    // ETS GRE General Test, shorter format in use since 22 September 2023 (about 1 hour 58 minutes).
    $structure = [
        ['Analytical Writing', 'One "Analyze an Issue" essay', '30 min'],
        ['Verbal Reasoning — section 1', '12 questions', '18 min'],
        ['Verbal Reasoning — section 2', '15 questions', '23 min'],
        ['Quantitative Reasoning — section 1', '12 questions', '21 min'],
        ['Quantitative Reasoning — section 2', '15 questions', '26 min'],
    ];
    $types = [
        ['Verbal Reasoning', 'bi-chat-square-text', 'tone-brand', 'gre-verbal-practice', [
            ['Text completion', 'A short passage with one to three blanks; choose the word for each blank.'],
            ['Sentence equivalence', 'One blank, six choices: pick the two words that both complete the sentence with the same meaning. Our practice shows these as word pairs.'],
            ['Reading comprehension', 'Academic passages on science, humanities and social science, with questions on main idea, detail, inference and vocabulary in context.'],
        ]],
        ['Quantitative Reasoning', 'bi-calculator', 'tone-emerald', 'gre-quantitative-practice', [
            ['Quantitative comparison', 'Compare Quantity A with Quantity B: A is greater, B is greater, they are equal, or it cannot be determined.'],
            ['Problem solving', 'Multiple-choice (one or more answers) and numeric-entry questions on arithmetic, algebra and geometry.'],
            ['Data interpretation', 'Questions on a table or graph: percentage change, averages and comparisons.'],
        ]],
    ];
@endphp

@section('content')
<section class="hero">
    <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        <div class="max-w-2xl">
            <p class="eyebrow"><i class="bi bi-globe-americas"></i> Study abroad · Master's &amp; PhD</p>
            <h1 class="mt-2">GRE Preparation</h1>
            <p class="mt-3 text-slate-600 lh-relaxed">
                The GRE General Test is the admission test most graduate schools abroad ask for. Learn the current test format, practise
                every question type with explanations, and take timed Verbal and Quantitative mocks at GRE level.
            </p>
            <div class="mt-4 d-flex flex-wrap gap-2">
                @if ($tests->firstWhere('slug', 'gre-full-length-mock'))
                    <a href="{{ route('tests.show', 'gre-full-length-mock') }}" class="btn btn-primary btn-lg"><i class="bi bi-stopwatch"></i> Take a GRE mock</a>
                @endif
                <a href="#gre-mcqs" class="btn btn-outline btn-lg"><i class="bi bi-list-check"></i> GRE practice MCQs</a>
            </div>
        </div>
    </div>
</section>

<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 pb-5 d-flex flex-column gap-5">

    {{-- About the test --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Know your test', 'title' => 'What is the GRE?', 'description' => 'A computer-based test run by ETS and accepted by graduate and business schools around the world.'])
        <div class="row g-4 mt-1">
            <div class="col-lg-7">
                <div class="sc-card p-lg h-100">
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li><strong>Who takes it:</strong> graduates applying for master's, MBA or PhD programmes abroad, especially in the USA and Canada. Many scholarship programmes also ask for GRE scores, so check what your programme requires.</li>
                        <li><strong>Format:</strong> since September 2023 the test takes about <strong>1 hour 58 minutes</strong>: one essay, two Verbal sections and two Quantitative sections (see the table).</li>
                        <li><strong>Scores:</strong> Verbal and Quantitative are each scored <strong>130–170</strong> in one-point steps; Analytical Writing is scored <strong>0–6</strong> in half-point steps. Scores stay valid for <strong>five years</strong>.</li>
                        <li><strong>Adaptive by section:</strong> how well you do in the first Verbal or Quantitative section decides how hard the second one is.</li>
                        <li><strong>No penalty for wrong answers</strong>, so never leave a question blank. An on-screen calculator is provided for the Quantitative sections.</li>
                        <li><strong>In Pakistan:</strong> the test is taken at authorised test centres in cities such as Islamabad, Lahore and Karachi, and the fee is paid in US dollars. Book and check the current fee on <a href="https://www.ets.org/gre" target="_blank" rel="noopener" class="link-brand small">ets.org/gre</a>.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                    <h3 class="fs-6 fw-bold text-slate-900 mb-0">Test structure</h3>
                    <div class="sc-table-wrap">
                        <table class="sc-table">
                            <thead><tr><th>Section</th><th>Questions</th><th class="text-end">Time</th></tr></thead>
                            <tbody>
                                @foreach ($structure as [$section, $questions, $time])
                                    <tr><td class="small fw-semibold text-slate-800">{{ $section }}</td><td class="small">{{ $questions }}</td><td class="text-end small text-nowrap">{{ $time }}</td></tr>
                                @endforeach
                                <tr><td class="fw-bold">Total</td><td class="small">54 questions + essay</td><td class="text-end fw-bold text-nowrap">1 h 58 min</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mb-0 small-xs text-slate-500">The essay comes first; the Verbal and Quantitative sections can appear in either order.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Question types --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Question types', 'title' => 'What the GRE asks', 'description' => 'Practise each type until the format feels familiar, then put it together in a timed mock.'])
        <div class="row g-4 mt-1">
            @foreach ($types as [$title, $icon, $tone, $practiceSlug, $items])
                <div class="col-lg-6">
                    <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-tile {{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                            <h3 class="fs-6 fw-bold text-slate-900 mb-0">{{ $title }}</h3>
                        </div>
                        <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3 flex-grow-1">
                            @foreach ($items as [$name, $what])<li><strong>{{ $name }}:</strong> {{ $what }}</li>@endforeach
                        </ul>
                        @if ($tests->firstWhere('slug', $practiceSlug))
                            <a href="{{ route('tests.show', $practiceSlug) }}" class="btn btn-outline btn-md w-100">Practise {{ strtolower($title) }}</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Practice MCQs --}}
    @if ($questionCounts->sum() > 0)
        <section id="gre-mcqs">
            @include('partials.section-heading', ['eyebrow' => 'Practice MCQs', 'title' => 'GRE practice MCQs', 'description' => Ui::number($questionCounts->sum()) . ' GRE-style questions with answers and explanations. The GRE mocks and practice tests include them in every section.'])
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
                                    <li><a href="{{ $question->url() }}" class="link-brand small">{{ Str::limit(preg_replace('/\s+/', ' ', $question->text), 110) }}</a></li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Tests --}}
    @if ($tests->isNotEmpty())
        <section>
            @include('partials.section-heading', ['eyebrow' => 'Test yourself', 'title' => 'GRE mock & practice tests', 'description' => 'Timed mocks use GRE section lengths and timings. Practice sets give instant feedback after every question.'])
            <div class="row g-4 mt-1">
                @foreach ($tests as $test)<div class="col-12 col-sm-6 col-lg-4">@include('partials.test-card')</div>@endforeach
            </div>
        </section>
    @endif

    {{-- GRE or HAT --}}
    <section>
        <div class="sc-card p-lg d-flex flex-column flex-md-row align-items-md-center gap-3">
            <span class="icon-tile tone-accent flex-shrink-0"><i class="bi bi-mortarboard"></i></span>
            <div class="flex-grow-1">
                <h3 class="fs-6 fw-bold text-slate-900 mb-1">Studying in Pakistan instead?</h3>
                <p class="mb-0 small text-slate-600">For MS/MPhil and PhD admission at Pakistani universities, HEC asks for the HAT (HEC Aptitude Test), not the GRE. Its verbal and quantitative sections test similar skills.</p>
            </div>
            <a href="{{ route('hat') }}" class="btn btn-outline btn-md text-nowrap">HAT preparation →</a>
        </div>
    </section>

    {{-- Tips --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Strategy', 'title' => 'Preparation tips'])
        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">Verbal</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>Build vocabulary every day, but learn words in sentences. GRE questions test how a word is used, not just its dictionary meaning.</li>
                        <li>In text completion, find the clue words first ("although", "because", "far from") and predict the blank before looking at the choices.</li>
                        <li>In sentence equivalence, the two answers must give the sentence the same meaning. A pair of synonyms that does not fit the sentence is a common trap.</li>
                        <li>Read one long academic article a day (science, economics, history) and summarise its argument in a sentence.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">Quantitative</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>For quantitative comparison, test several values, including zero, negatives and fractions, before answering. If different values give different results, the answer is "cannot be determined".</li>
                        <li>The maths is mostly school level (percentages, ratios, algebra, geometry, statistics), so accuracy and speed matter more than advanced topics.</li>
                        <li>Use the on-screen calculator only for awkward arithmetic. Estimating is often faster.</li>
                        <li>Take at least two full-length timed mocks before test day and review every wrong answer.</li>
                    </ul>
                </div>
            </div>
        </div>
        <p class="mt-3 mb-0 small-xs text-slate-500"><i class="bi bi-info-circle"></i> GRE® is a registered trademark of ETS. StudyCirclePak is not affiliated with or endorsed by ETS; all practice questions here are our own. Confirm the current format, fees and test dates on <a href="https://www.ets.org/gre" target="_blank" rel="noopener" class="link-brand small-xs">ets.org/gre</a> before your test.</p>
    </section>
</div>
@endsection
