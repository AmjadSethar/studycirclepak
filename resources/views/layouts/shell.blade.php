{{-- Sidebar shell shared by the member dashboard and the admin panel. Expects $shellItems, $shellTitle, $shellAccent. --}}
@extends('layouts.base')

@section('noindex', true)

@section('body')
    <div class="min-vh-100">
        @include('partials.navbar')
        <div class="shell {{ $shellAccent }}">
            <aside class="shell-aside">
                <div class="head">@include($shellHeader)</div>
                @include('partials.side-nav', ['items' => $shellItems])
            </aside>

            <div class="shell-main">
                <div class="shell-topbar">
                    <span class="small fw-bold text-slate-900">{{ $shellTitle }}</span>
                    <button type="button" class="nav-icon-btn" style="width:2.25rem;height:2.25rem" data-bs-toggle="offcanvas" data-bs-target="#shellMenu" aria-label="Open menu">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
                <div class="shell-content">
                    @yield('content')
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-start {{ $shellAccent }}" tabindex="-1" id="shellMenu" style="width: 18rem;">
            <div class="offcanvas-header border-bottom border-slate-100">
                @include($shellHeader)
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
            </div>
            @include('partials.side-nav', ['items' => $shellItems])
        </div>
    </div>
    @if ($shellAccent === '')
        @include('partials.bottom-nav')
    @endif
@endsection
