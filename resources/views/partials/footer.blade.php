@php
    $columns = [
        'Practice' => [['MCQs', route('mcqs')], ['Quizzes', route('quizzes')], ['Categories', route('categories')], ['Practice Tests', route('practice-tests')], ['Mock Tests', route('mock-tests')], ['Jobs', route('jobs')], ['Exams', route('exams')], ['LAT & Law-GAT Prep', route('law')], ['HAT Prep (HEC)', route('hat')], ['GRE Prep', route('gre')]],
        'Community' => [['Leaderboard', route('leaderboard')], ['Submit MCQs', route('submit-question')], ['Achievements', route('dashboard.achievements')]],
        'Company' => [['About StudyCirclePak', route('about')], ['Contact', route('contact')], ['FAQ', route('faq')], ['Privacy Policy', route('privacy')], ['Terms of Service', route('terms')]],
        // Logged-in visitors get their own pages here instead of Log In / Register.
        'Account' => auth()->check()
            ? [['Dashboard', route('dashboard')], ['My Profile', route('dashboard.profile')], ['Saved Questions', route('dashboard.saved')], ['Settings', route('dashboard.settings')]]
            : [['Log In', route('login')], ['Register', route('register')], ['Dashboard', route('dashboard')]],
    ];
@endphp
<footer class="sc-footer">
    <div class="container-wide mx-auto px-3 px-sm-4 px-lg-5 py-5">
        <div class="row g-5">
            <div class="col-12 col-lg-4">
                <a href="{{ route('home') }}" class="brand-logo"><span class="mark"><i class="bi bi-mortarboard"></i></span> StudyCirclePak</a>
                <p class="mt-3 small text-slate-500 lh-relaxed" style="max-width: 20rem;">
                    Your preparation partner for government jobs, private jobs, entry tests and competitive exams.
                </p>
                <div class="d-flex gap-2 mt-3">
                    {{-- Social pages come from config/app.php ('social'). --}}
                    @foreach (config('app.social', []) as [$icon, $label, $href])
                        <a href="{{ $href }}" class="social-btn" aria-label="StudyCirclePak on {{ $label }}" title="{{ $label }}" target="_blank" rel="noopener me"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span class="visually-hidden">StudyCirclePak on {{ $label }}</span></a>
                    @endforeach
                    @foreach ([['envelope', route('contact'), 'Contact us'], ['question-circle', route('faq'), 'FAQ'], ['search', route('search'), 'Search MCQs']] as [$icon, $href, $label])
                        <a href="{{ $href }}" class="social-btn" title="{{ $label }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span class="visually-hidden">{{ $label }}</span></a>
                    @endforeach
                </div>
            </div>
            @foreach ($columns as $title => $links)
                <div class="col-6 col-sm-3 col-lg-2">
                    <h3>{{ $title }}</h3>
                    <ul class="list-unstyled mt-3 d-flex flex-column gap-2 mb-0">
                        @foreach ($links as [$label, $url])
                            <li><a href="{{ $url }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-5 pt-4 border-top border-slate-100 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
            <div class="d-flex flex-column flex-sm-row align-items-center gap-2 gap-sm-3">
                <p class="mb-0 small-xs text-slate-400">© {{ date('Y') }} {{ $siteSettings->site_name ?? 'StudyCirclePak' }}. All rights reserved.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('privacy') }}" class="small-xs text-slate-400">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="small-xs text-slate-400">Terms of Service</a>
                </div>
            </div>
            <p class="mb-0 small-xs fw-medium text-slate-400">{{ $siteSettings->tagline ?? 'Practice Smarter. Prepare Better. Get Ahead.' }}</p>
        </div>
    </div>
</footer>
