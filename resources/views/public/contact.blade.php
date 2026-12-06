@extends('layouts.public')

@section('title', 'Contact Us')
@section('description', "Questions, feedback or partnership ideas — we'd love to hear from you.")

@section('content')
<div class="container-md mx-auto px-3 px-sm-4 py-5">
    @include('partials.section-heading', ['h1' => true, 'eyebrow' => 'Get in touch', 'title' => 'Contact Us', 'description' => "Questions, feedback or partnership ideas — we'd love to hear from you."])

    <div class="row g-4 mt-3">
        <div class="col-lg-5 d-flex flex-column gap-3">
            @foreach ([['envelope', 'Email', $siteSettings->support_email], ['telephone', 'Phone', '0319 7910315'], ['geo-alt', 'Office', 'Karachi, Pakistan']] as [$icon, $label, $value])
                <div class="sc-card p-md d-flex align-items-center gap-3">
                    <span class="icon-tile sm tone-brand rounded-xl"><i class="bi bi-{{ $icon }}"></i></span>
                    <div>
                        <p class="mb-0 small-xs fw-semibold text-slate-400">{{ $label }}</p>
                        <p class="mb-0 small fw-semibold text-slate-800">{{ $value }}</p>
                    </div>
                </div>
            @endforeach
            <div class="sc-card p-md bg-brand-50 d-flex align-items-start gap-3">
                <i class="bi bi-chat-dots text-brand fs-5"></i>
                <p class="mb-0 small lh-relaxed" style="color: var(--brand-800)">
                    For fastest support, check our <a href="{{ route('faq') }}" class="fw-semibold text-decoration-underline" style="color: inherit">FAQ</a> first — most common questions are answered there.
                </p>
            </div>
        </div>

        <div class="col-lg-7">
            <form method="POST" action="{{ route('contact.send') }}" class="sc-card p-lg d-flex flex-column gap-3">
                @csrf
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="name">Full name</label>
                        <input class="form-control" id="name" name="name" required maxlength="100" value="{{ old('name', auth()->user()?->name) }}">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" required value="{{ old('email', auth()->user()?->email) }}">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="subject">Subject</label>
                    <input class="form-control" id="subject" name="subject" required maxlength="200" value="{{ old('subject') }}">
                </div>
                <div>
                    <label class="form-label" for="message">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required maxlength="5000">{{ old('message') }}</textarea>
                </div>
                <div><button type="submit" class="btn btn-primary btn-lg">Send Message</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
