@extends('layouts.base')

@section('body')
    <div class="d-flex flex-column min-vh-100 has-bottom-nav">
        @if ($siteSettings->maintenance_mode)
            <div class="maintenance-bar">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ $siteSettings->site_name }} is undergoing scheduled maintenance. Some features may be temporarily unavailable.
            </div>
        @endif
        @include('partials.navbar')
        <main class="flex-grow-1">
            @yield('content')
        </main>
        @include('partials.footer')
    </div>
    @include('partials.bottom-nav')
@endsection
