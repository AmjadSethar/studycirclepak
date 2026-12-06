{{-- Shared layout for Privacy Policy / Terms of Service. Needs $legalTitle, $legalDescription, $sections [[heading, body], ...]. --}}
@extends('layouts.public')

@section('title', $legalTitle)
@section('description', $legalDescription)

@section('content')
<div class="container-narrow mx-auto px-3 px-sm-4 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Legal', 'title' => $legalTitle, 'description' => 'Last updated: September 2026'])
    <div class="mt-4 d-flex flex-column gap-4 small text-slate-600 lh-relaxed">
        @foreach ($sections as $i => [$heading, $body])
            <section>
                <h2 class="fs-6 fw-bold text-slate-900">{{ $i + 1 }}. {{ $heading }}</h2>
                <p class="mt-2 mb-0">{!! $body !!}</p>
            </section>
        @endforeach
    </div>
</div>
@endsection
