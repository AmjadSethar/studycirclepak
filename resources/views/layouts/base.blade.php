@php
    // Inline @section values arrive already escaped; decode once so {{ }} below escapes them exactly once.
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $fullTitle = $pageTitle && $pageTitle !== 'StudyCirclePak' ? "{$pageTitle} — StudyCirclePak" : 'StudyCirclePak';
    $metaDescription = html_entity_decode(trim($__env->yieldContent('description')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: 'Free MCQs with explanations and mock tests for CSS, PMS, FPSC, PPSC, SPSC, NTS and job tests. Practise, find weak areas and track your progress.';
    // Pages may set @section('canonical'); otherwise the current URL without query string is used.
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-base" content="{{ url('/') }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="StudyCirclePak">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="StudyCirclePak — Free MCQs & Mock Tests">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('og-image.png') }}">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    {{-- Page 2+ of a list repeats page 1's title and intro; keep it out of the index but let Google follow its links. --}}
    @if (View::hasSection('noindex') || (int) request()->query('page', 1) > 1)<meta name="robots" content="noindex, follow">@endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon-96x96.png') }}" type="image/png" sizes="96x96">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#2563eb">
    {{-- Light theme by default; dark only when the visitor chose it with the toggle. Runs before the CSS so there is no flash. --}}
    <script>(function(){var t;try{t=localStorage.getItem('theme')}catch(e){}document.documentElement.setAttribute('data-bs-theme',t==='dark'?'dark':'light')})();</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"></noscript>
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @stack('head')
</head>
<body class="@yield('body-class')">
    @yield('body')

    <div class="toast-container position-fixed top-0 end-0 p-3" id="toastArea"></div>

    {{-- Generic confirm dialog used by <form data-confirm="..."> --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4">
                    <h2 class="modal-title mb-2">Are you sure?</h2>
                    <p class="confirm-message text-slate-500 small mb-4"></p>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline btn-md" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger btn-md confirm-go">Confirm</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.report-modal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('chart')
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    @stack('scripts')
    <script>
        @if (session('toast'))
            showToast(@json(session('toast')[0]), @json(session('toast')[1] ?? 'success'));
        @endif
        @if ($errors->any() && ! isset($inlineErrors))
            showToast(@json($errors->first()), 'error');
        @endif
    </script>
</body>
</html>
