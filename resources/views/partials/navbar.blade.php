@php
    $navLinks = [
        ['Home', route('home'), request()->routeIs('home')],
        ['MCQs', route('mcqs'), request()->routeIs('mcqs')],
        ['Quizzes', route('quizzes'), request()->routeIs('quizzes'), 'xxl'],
        ['Practice Tests', route('practice-tests'), request()->routeIs('practice-tests'), 'xxl'],
        ['Mock Tests', route('mock-tests'), request()->routeIs('mock-tests'), 'xl'],
        ['Jobs', route('jobs'), request()->routeIs('jobs', 'jobs.posting')],
        ['Exams', route('exams'), request()->routeIs('exams', 'exams.show', 'admissions.show')],
    ];
    // "Test Prep" menu: the exam preparation guides.
    $prepLinks = [
        ['HAT Prep (HEC)', route('hat'), request()->routeIs('hat'), 'mortarboard'],
        ['GRE Prep', route('gre'), request()->routeIs('gre'), 'globe-americas'],
        ['LAT & Law-GAT Prep', route('law'), request()->routeIs('law'), 'hammer'],
    ];
    $prepActive = collect($prepLinks)->contains(fn ($link) => $link[2]);
    $quickPracticeUrl = route('practice.session', ['difficulty' => 'Mixed', 'count' => 10]);
    $user = auth()->user();
    $caSections = \App\Models\Category::CURRENT_AFFAIRS_SECTIONS;
    $caActive = request()->routeIs('current-affairs') || request()->route('categorySlug') === 'current-affairs';
@endphp
<header class="sc-navbar">
    <div class="container-wide nav-container mx-auto px-3 px-sm-4 px-lg-5 inner d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="brand-logo flex-shrink-0">
            <span class="mark"><i class="bi bi-mortarboard"></i></span> StudyCirclePak
        </a>

        <nav class="d-none d-lg-flex align-items-center">
            @foreach ($navLinks as $link)
                @php [$label, $url, $active] = $link; $from = $link[3] ?? null; @endphp
                <a href="{{ $url }}" class="nav-pill {{ $active ? 'active' : '' }} {{ $from ? 'd-none d-' . $from . '-inline-flex' : '' }}">{{ $label }}</a>
                @if ($label === 'MCQs')
                    <div class="dropdown nav-dropdown">
                        <button type="button" class="nav-pill border-0 bg-transparent dropdown-toggle {{ $caActive ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">Current Affairs</button>
                        <div class="dropdown-menu">
                            @foreach ($caSections as $key => $sec)
                                <a class="dropdown-item {{ request()->route('section') === $key ? 'active' : '' }}" href="{{ route('current-affairs', $key) }}"><i class="bi bi-{{ $key === 'pakistan' ? 'flag' : 'globe2' }}"></i> {{ $sec['name'] }}</a>
                            @endforeach
                            <a class="dropdown-item" href="{{ route('mcqs', 'current-affairs') }}"><i class="bi bi-collection"></i> All Current Affairs</a>
                        </div>
                    </div>
                @endif
            @endforeach
            <div class="dropdown nav-dropdown">
                <button type="button" class="nav-pill border-0 bg-transparent dropdown-toggle {{ $prepActive ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">Test Prep</button>
                <div class="dropdown-menu">
                    @foreach ($prepLinks as [$label, $url, $active, $icon])
                        <a class="dropdown-item {{ $active ? 'active' : '' }}" href="{{ $url }}"><i class="bi bi-{{ $icon }}"></i> {{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ $quickPracticeUrl }}" rel="nofollow" class="nav-action brand d-none d-xl-inline-flex" title="Start a 10-question warm-up">
                <i class="bi bi-lightning-charge"></i> <span class="nav-label-wide">Quick Practice</span>
            </a>
            <a href="{{ route('submit-question') }}" class="nav-action accent d-none d-xl-inline-flex" title="Submit MCQs — requires login">
                <i class="bi bi-plus-circle"></i> <span class="nav-label-wide">Submit MCQs</span>
            </a>
            <a href="{{ route('search') }}" class="nav-icon-btn d-none d-sm-inline-flex" title="Search"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Search MCQs</span></a>
            <button type="button" class="nav-icon-btn theme-toggle" data-theme-toggle aria-label="Switch between light and dark theme" title="Light / dark theme">
                <i class="bi bi-moon-stars"></i><i class="bi bi-sun"></i>
            </button>

            @auth
                <div class="dropdown">
                    <button class="border-0 bg-transparent p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <span class="avatar">{{ $user->initial() }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="px-3 py-2 border-bottom border-slate-100">
                            <p class="mb-0 small fw-semibold text-slate-800">{{ $user->name }}</p>
                            <p class="mb-0 small-xs text-slate-500 text-truncate">{{ $user->email }}</p>
                        </div>
                        <a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                        <a class="dropdown-item" href="{{ route('dashboard.profile') }}"><i class="bi bi-person"></i> Profile</a>
                        <a class="dropdown-item" href="{{ route('dashboard.settings') }}"><i class="bi bi-gear"></i> Account Settings</a>
                        @if ($user->isStaff())
                            <a class="dropdown-item" href="{{ $user->homeUrl() }}"><i class="bi bi-shield-check"></i> {{ $user->isAdmin() ? 'Admin Panel' : 'Moderation' }}</a>
                        @endif
                        <a class="dropdown-item" href="{{ route('submit-question') }}"><i class="bi bi-plus-circle"></i> Submit MCQs</a>
                        <div class="border-top border-slate-100 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}" data-no-loading>
                                @csrf
                                <button type="submit" class="dropdown-item danger" data-no-loading><i class="bi bi-box-arrow-right"></i> Log Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="d-none d-sm-flex align-items-center gap-2">
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Log In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get Started</a>
                </div>
            @endauth

            <button type="button" class="nav-icon-btn d-lg-none text-slate-600" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Open menu">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" style="width: 18rem;">
    <div class="offcanvas-header pb-2">
        <span class="fw-bold text-slate-900">Menu</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column pt-2">
        <a href="{{ $quickPracticeUrl }}" rel="nofollow" class="btn btn-primary btn-md mb-2 fw-bold"><i class="bi bi-lightning-charge"></i> Quick Practice (10 Questions)</a>
        <a href="{{ route('submit-question') }}" class="btn btn-md mb-3 fw-bold tone-accent border" style="border-color: var(--accent-200) !important;"><i class="bi bi-plus-circle"></i> Submit MCQs</a>
        <nav class="d-flex flex-column gap-1">
            @foreach ($navLinks as [$label, $url, $active])
                <a href="{{ $url }}" class="menu-link {{ $active ? 'active' : '' }}">{{ $label }}</a>
                @if ($label === 'MCQs')
                    @foreach ($caSections as $key => $sec)
                        <a href="{{ route('current-affairs', $key) }}" class="menu-link {{ request()->route('section') === $key ? 'active' : '' }}">{{ $sec['name'] }}</a>
                    @endforeach
                @endif
            @endforeach
            @foreach ($prepLinks as [$label, $url, $active])
                <a href="{{ $url }}" class="menu-link {{ $active ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('search') }}" class="menu-link {{ request()->routeIs('search') ? 'active' : '' }}">Search</a>
            <a href="{{ route('leaderboard') }}" class="menu-link {{ request()->routeIs('leaderboard') ? 'active' : '' }}">Leaderboard</a>
            <a href="{{ route('faq') }}" class="menu-link {{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
        </nav>
        <div class="mt-auto d-flex flex-column gap-2 border-top border-slate-100 pt-4">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-md">Go to Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="d-grid">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-md">Log Out</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-md">Get Started</a>
                <a href="{{ route('login') }}" class="btn btn-outline btn-md">Log In</a>
            @endauth
        </div>
    </div>
</div>
