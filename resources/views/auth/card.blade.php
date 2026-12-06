{{-- Centered auth card wrapper. Sections: icon, heading, subheading, card, footer. --}}
@extends('layouts.public')

@section('noindex', true)

@section('content')
<div class="mx-auto d-flex flex-column justify-content-center px-3 py-5" style="max-width: 28rem; min-height: 78vh;">
    <div class="d-flex flex-column align-items-center text-center">
        <span class="icon-tile lg tone-solid rounded-xl" style="width:3rem;height:3rem;font-size:1.35rem"><i class="bi bi-@yield('icon', 'mortarboard')"></i></span>
        <h1 class="mt-3 fs-4 fw-extrabold text-slate-900">@yield('heading')</h1>
        @hasSection('subheading')<p class="mt-1 mb-0 small text-slate-500">@yield('subheading')</p>@endif
    </div>
    <div class="sc-card mt-4" style="padding: 1.5rem;">
        @yield('card')
    </div>
    @hasSection('footer')<p class="mt-4 text-center small text-slate-500">@yield('footer')</p>@endif
</div>
@endsection
