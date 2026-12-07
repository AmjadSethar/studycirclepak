@extends('layouts.public')

@section('title', 'LAT & Law-GAT Preparation')
@section('description', 'Prepare for the HEC Law Admission Test (LAT) and the Law Graduate Assessment Test (Law-GAT) with law MCQs, mock tests, statutes, legal maxims and landmark cases.')

@php
    $latPattern = [
        ['Essay (English or Urdu, max 200 words)', 15, 'Written'],
        ['Personal statement (English or Urdu, max 200 words)', 10, 'Written'],
        ['English', 20, 'MCQs'],
        ['General Knowledge', 20, 'MCQs'],
        ['Islamic Studies / Ethics', 10, 'MCQs'],
        ['Pakistan Studies', 10, 'MCQs'],
        ['Urdu', 10, 'MCQs'],
        ['Mathematics', 5, 'MCQs'],
    ];
    $latPractice = [
        ['English', 'english'], ['General Knowledge', 'general-knowledge'], ['Islamiat', 'islamiat'],
        ['Pakistan Studies', 'pakistan-studies'], ['Mathematics', 'mathematics'],
    ];
    $statutes = [
        ['Constitution of the Islamic Republic of Pakistan', '1973', 'Art. 2A Objectives Resolution · Arts. 8–28 fundamental rights · Art. 10A fair trial · Art. 184(3) Supreme Court original jurisdiction · Art. 189 binding precedent · Art. 199 High Court writs · Art. 203C Federal Shariat Court'],
        ['Pakistan Penal Code', '1860', 'S. 34 common intention · Ss. 96–106 private defence · S. 107 abetment · S. 120-A conspiracy · Ss. 299–338 qisas & diyat · S. 378 theft · S. 405 criminal breach of trust · S. 420 cheating · S. 489-F dishonoured cheque · S. 499 defamation'],
        ['Code of Criminal Procedure', '1898', 'S. 22-A Justice of the Peace · S. 154 FIR · S. 161 police statements · S. 164 confessions · S. 167 remand (max 15 days) · S. 173 police report · S. 342 examination of accused · S. 345 compounding · Ss. 496–498 bail · S. 491 habeas corpus · S. 561-A inherent powers'],
        ['Code of Civil Procedure', '1908', 'S. 9 jurisdiction · S. 10 res sub judice · S. 11 res judicata · S. 96 first appeal · S. 114 review · S. 115 revision · S. 151 inherent powers · O. VII R. 11 rejection of plaint · O. XXI execution · O. XXXIX temporary injunctions'],
        ['Contract Act', '1872', 'S. 2 definitions · S. 10 valid contract · S. 11 competence · Ss. 14–18 free consent · S. 27 restraint of trade · S. 56 impossibility · S. 73 damages · S. 124 indemnity · S. 126 guarantee · S. 148 bailment · S. 182 agent'],
        ['Qanun-e-Shahadat Order', '1984', 'Art. 17 competence & number of witnesses · Art. 38 confession to police not provable · Art. 117 burden of proof · replaced the Evidence Act, 1872'],
        ['Specific Relief Act', '1877', 'S. 12 specific performance · S. 42 declaratory suits · S. 54 perpetual injunctions'],
        ['Limitation Act', '1908', 'S. 3 time-barred suits dismissed · S. 5 extension of time (condonation of delay)'],
        ['Transfer of Property Act', '1882', 'S. 54 sale · S. 58 mortgage · S. 105 lease · S. 122 gift'],
        ['Muslim Family Laws Ordinance', '1961', 'S. 5 registration of nikah · S. 6 polygamy (Arbitration Council) · S. 7 talaq notice, effective after 90 days · S. 9 maintenance'],
        ['Dissolution of Muslim Marriages Act', '1939', 'Grounds on which a wife may seek dissolution of marriage'],
    ];
    $maxims = [
        ['Audi alteram partem', 'Hear the other side'],
        ['Nemo judex in causa sua', 'No one should be a judge in their own cause'],
        ['Actus non facit reum nisi mens sit rea', 'An act is not guilty unless the mind is guilty'],
        ['Ignorantia juris non excusat', 'Ignorance of the law is no excuse'],
        ['Ubi jus ibi remedium', 'Where there is a right, there is a remedy'],
        ['Res ipsa loquitur', 'The thing speaks for itself'],
        ['Volenti non fit injuria', 'No injury is done to a willing person'],
        ['Nemo dat quod non habet', 'No one gives what they do not have'],
        ['Caveat emptor', 'Let the buyer beware'],
        ['Pacta sunt servanda', 'Agreements must be kept'],
        ['Stare decisis', 'Stand by what has been decided'],
        ['Ratio decidendi', 'The reason for the decision (binding)'],
        ['Obiter dictum', 'A remark in passing (persuasive only)'],
        ['Res judicata', 'A matter already judged'],
        ['Locus standi', 'Standing to bring a case'],
        ['Ultra vires', 'Beyond the powers'],
        ['Suo motu', 'On its own motion'],
        ['Amicus curiae', 'A friend of the court'],
        ['Habeas corpus', 'You may have the body'],
        ['Quo warranto', 'By what authority?'],
    ];
    $cases = [
        ['Federation of Pakistan v. Maulvi Tamizuddin Khan', '1955', 'Upheld the Governor-General\'s dissolution of the first Constituent Assembly, opening the way for the doctrine of necessity.'],
        ['State v. Dosso', '1958', 'Validated the 1958 martial law using Kelsen\'s theory that a successful revolution creates a new legal order.'],
        ['Asma Jilani v. Government of the Punjab', '1972', 'Overruled Dosso and held that Yahya Khan was a usurper whose martial law had no legal validity.'],
        ['Begum Nusrat Bhutto v. Chief of Army Staff', '1977', 'Validated the 1977 martial law under the doctrine of necessity.'],
        ['Benazir Bhutto v. Federation of Pakistan', '1988', 'Gave a broad reading of Article 184(3), opening the door to public interest litigation.'],
        ['Shehla Zia v. WAPDA', '1994', 'Held that the right to life (Article 9) includes the right to a clean and healthy environment.'],
        ['Mohori Bibee v. Dharmodas Ghose', '1903', 'An agreement with a minor is void ab initio.'],
        ['Carlill v. Carbolic Smoke Ball Co.', '1893', 'A general offer to the world can be accepted by performing its conditions.'],
        ['Hadley v. Baxendale', '1854', 'Damages for breach of contract are limited to losses that were foreseeable (remoteness).'],
        ['Donoghue v. Stevenson', '1932', 'The "neighbour principle", the foundation of the modern law of negligence.'],
        ['Rylands v. Fletcher', '1868', 'Strict liability for the escape of dangerous things brought onto land.'],
        ['Marbury v. Madison', '1803', 'Established judicial review: courts may strike down laws that conflict with the constitution.'],
    ];
@endphp

@section('content')
<section class="hero">
    <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        <div class="max-w-2xl">
            <p class="eyebrow"><i class="bi bi-hammer"></i> Law Preparation</p>
            <h1 class="mt-2">LAT &amp; Law-GAT Preparation</h1>
            <p class="mt-3 text-slate-600 lh-relaxed">
                Everything a law student needs in one place: test patterns, {{ Ui::number($subjectCounts->sum()) }} law MCQs across
                {{ $category?->subjects->count() ?? 0 }} subjects, timed mock tests, and quick-revision notes on statutes, legal maxims and landmark cases.
            </p>
            <div class="mt-4 d-flex flex-wrap gap-2">
                @if ($gatMock = $tests->firstWhere('slug', 'law-gat-full-length-mock'))
                    <a href="{{ route('tests.show', $gatMock->slug) }}" class="btn btn-primary btn-lg"><i class="bi bi-stopwatch"></i> Take a Law-GAT mock</a>
                @endif
                <a href="{{ route('mcqs', 'law') }}" class="btn btn-outline btn-lg"><i class="bi bi-list-check"></i> Browse law MCQs</a>
            </div>
        </div>
    </div>
</section>

<div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 pb-5 d-flex flex-column gap-5">

    {{-- Which test? --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Know your test', 'title' => 'LAT vs Law-GAT', 'description' => 'Two different HEC tests at two different stages of a legal career.'])
        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icon-tile tone-brand"><i class="bi bi-door-open"></i></span>
                        <div>
                            <h3 class="fs-5 fw-bold text-slate-900 mb-0">LAT: Law Admission Test</h3>
                            <p class="mb-0 small text-slate-500">For admission to the 5-year LLB programme</p>
                        </div>
                    </div>
                    <p class="mb-0 small text-slate-600">A 100-mark aptitude test. You need <strong>50 marks to pass</strong>. It tests language, general awareness and writing, not law, so build your base in the subjects below.</p>
                    <div class="sc-table-wrap">
                        <table class="sc-table">
                            <thead><tr><th>Section</th><th>Type</th><th class="text-end">Marks</th></tr></thead>
                            <tbody>
                                @foreach ($latPattern as [$section, $marks, $type])
                                    <tr><td class="small">{{ $section }}</td><td><span class="sc-badge {{ $type === 'MCQs' ? 'brand' : 'accent' }}">{{ $type }}</span></td><td class="text-end fw-semibold">{{ $marks }}</td></tr>
                                @endforeach
                                <tr><td class="fw-bold">Total</td><td></td><td class="text-end fw-bold">100</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        @if ($latMock = $tests->firstWhere('slug', 'lat-mock-test'))
                            <a href="{{ route('tests.show', $latMock->slug) }}" class="btn btn-primary btn-md w-100 mb-3"><i class="bi bi-stopwatch"></i> Take the LAT mock ({{ $latMock->totalQuestions() }} MCQs, {{ $latMock->duration_minutes }} min)</a>
                        @endif
                        <p class="small fw-semibold text-slate-700 mb-2">Or practise one section at a time</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($latPractice as [$label, $slug])
                                <a href="{{ route('practice.session', ['category' => $slug, 'difficulty' => 'Mixed', 'count' => 20]) }}" rel="nofollow" class="btn btn-outline btn-sm">{{ $label }}</a>
                            @endforeach
                            @if ($tests->firstWhere('slug', 'lat-legal-aptitude-practice'))
                                <a href="{{ route('tests.show', 'lat-legal-aptitude-practice') }}" class="btn btn-outline btn-sm">Legal aptitude</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sc-card p-lg h-100 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icon-tile tone-accent"><i class="bi bi-person-badge"></i></span>
                        <div>
                            <h3 class="fs-5 fw-bold text-slate-900 mb-0">Law-GAT: Law Graduate Assessment Test</h3>
                            <p class="mb-0 small text-slate-500">For law graduates seeking enrolment as advocates</p>
                        </div>
                    </div>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-1 ps-3">
                        <li><strong>100 MCQs</strong> on law subjects. You need <strong>50 out of 100</strong> to pass.</li>
                        <li>Passing is <strong>mandatory</strong> for enrolment with the Bar. It does not give the right to practise by itself, because the Bar Council's other requirements still apply.</li>
                        <li>A passing score stays valid for <strong>two years</strong>. Candidates get up to <strong>seven attempts</strong>.</li>
                        <li>Eligibility: an LLB or equivalent degree recognised by HEC / the Pakistan Bar Council.</li>
                    </ul>
                    <div>
                        <p class="small fw-semibold text-slate-700 mb-2">Core areas to revise</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach (['Constitution', 'PPC', 'CrPC', 'CPC', 'Contract Act', 'Qanun-e-Shahadat', 'Torts', 'Jurisprudence', 'Islamic & Family Law', 'International Law'] as $area)
                                <span class="sc-badge neutral">{{ $area }}</span>
                            @endforeach
                        </div>
                    </div>
                    <p class="mb-0 small-xs text-slate-500">If the paper is 100 questions in 2 hours, you have about <strong>72 seconds per question</strong>. Our full-length mock uses the same pace.</p>
                </div>
            </div>
        </div>
        <p class="mt-3 mb-0 small-xs text-slate-500"><i class="bi bi-info-circle"></i> Patterns are based on HEC announcements for 2026 and can change. Always confirm the latest syllabus, dates and eligibility on the official <a href="https://www.hec.gov.pk" target="_blank" rel="noopener" class="link-brand small-xs">HEC website</a> before your test.</p>
    </section>

    {{-- Tests --}}
    @if ($tests->isNotEmpty())
        <section>
            @include('partials.section-heading', ['eyebrow' => 'Test yourself', 'title' => 'Law mock & practice tests', 'description' => 'Timed mocks simulate exam day. Practice sets give instant feedback after every question.'])
            <div class="row g-4 mt-1">
                @foreach ($tests as $test)<div class="col-12 col-sm-6 col-lg-4">@include('partials.test-card')</div>@endforeach
            </div>
        </section>
    @endif

    {{-- Practice by subject --}}
    @if ($category)
        <section>
            @include('partials.section-heading', ['eyebrow' => 'Practice by subject', 'title' => 'Law subjects', 'description' => 'Pick a subject for a quick 10-question session with explanations.'])
            <div class="row g-3 mt-1">
                @foreach ($category->subjects as $subject)
                    @php $n = (int) ($subjectCounts[$subject->name] ?? 0); @endphp
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="sc-card p-md h-100 d-flex align-items-center justify-content-between gap-3">
                            <div class="min-w-0">
                                <p class="mb-0 fw-semibold text-slate-900 small">{{ $subject->name }}</p>
                                <p class="mb-0 small-xs text-slate-500">{{ $n }} {{ Str::plural('question', $n) }}</p>
                            </div>
                            @if ($n > 0)
                                <a href="{{ route('practice.session', ['category' => 'law', 'subject' => $subject->name, 'difficulty' => 'Mixed', 'count' => min(10, $n)]) }}" rel="nofollow" class="btn btn-outline btn-sm">Practise</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Statutes --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Study material', 'title' => 'Key statutes at a glance', 'description' => 'The sections examiners ask about most. Read them in the bare Act, not just in notes.'])
        <div class="sc-table-wrap mt-3">
            <table class="sc-table">
                <thead><tr><th>Statute</th><th>Year</th><th>Key provisions</th></tr></thead>
                <tbody>
                    @foreach ($statutes as [$name, $year, $keys])
                        <tr>
                            <td class="fw-semibold text-slate-800" style="min-width: 12rem;">{{ $name }}</td>
                            <td>{{ $year }}</td>
                            <td class="small text-slate-600" style="min-width: 18rem;">{{ $keys }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Maxims --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Study material', 'title' => 'Legal maxims & terms', 'description' => 'These come up in both LAT legal-aptitude questions and the Law-GAT.'])
        <div class="row g-2 mt-1">
            @foreach ($maxims as [$maxim, $meaning])
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="rounded-3 bg-slate-50 px-3 py-2 h-100">
                        <p class="mb-0 small fw-semibold text-slate-900 fst-italic">{{ $maxim }}</p>
                        <p class="mb-0 small-xs text-slate-600">{{ $meaning }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Cases --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Study material', 'title' => 'Landmark cases', 'description' => 'Know the year, the court\'s holding and why it matters.'])
        <div class="row g-3 mt-1">
            @foreach ($cases as [$name, $year, $held])
                <div class="col-12 col-md-6">
                    <div class="sc-card p-md h-100">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <p class="mb-0 small fw-bold text-slate-900 fst-italic">{{ $name }}</p>
                            <span class="sc-badge neutral flex-shrink-0">{{ $year }}</span>
                        </div>
                        <p class="mt-1 mb-0 small text-slate-600">{{ $held }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tips --}}
    <section>
        @include('partials.section-heading', ['eyebrow' => 'Strategy', 'title' => 'Preparation tips'])
        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">For the LAT</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>The essay and personal statement are worth 25 marks. Practise writing tight 200-word pieces on current topics, and say why you want to study law.</li>
                        <li>English and GK together make up 40 marks. Do a daily set of synonyms, antonyms and prepositions, and read the newspaper.</li>
                        <li>Don't skip Urdu (10 marks) or Maths (5 marks). Basic vocabulary and arithmetic are quick marks.</li>
                        <li>Learn common legal maxims and terms. They help with reasoning questions and in your first year of LLB.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sc-card p-lg h-100">
                    <h3 class="fs-6 fw-bold text-slate-900">For the Law-GAT</h3>
                    <ul class="small text-slate-600 mb-0 d-flex flex-column gap-2 ps-3">
                        <li>Revise from the bare Acts. Section and article numbers are asked directly.</li>
                        <li>Give extra time to the Constitution, PPC, CrPC, CPC and the Contract Act. They make up the bulk of most papers.</li>
                        <li>For every landmark case, learn the year, the court and the principle it decided.</li>
                        <li>Take at least two full-length timed mocks before the test, and review every wrong answer's explanation.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
