@extends('layouts.admin')

@section('page-title', 'Site Settings')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Site Settings</h1>
        <p class="page-sub">General configuration for the StudyCirclePak platform.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="stack">
        @csrf @method('PUT')
        <div class="sc-card p-lg d-flex flex-column gap-3">
            <h2 class="small fw-bold text-slate-800 mb-0">General</h2>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label" for="site-name">Site name</label>
                    <input class="form-control" id="site-name" name="site_name" required value="{{ old('site_name', $settings->site_name) }}">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="tagline">Tagline</label>
                    <input class="form-control" id="tagline" name="tagline" required value="{{ old('tagline', $settings->tagline) }}">
                </div>
            </div>
            <div>
                <label class="form-label" for="support-email">Support email</label>
                <input class="form-control" id="support-email" name="support_email" type="email" required value="{{ old('support_email', $settings->support_email) }}">
            </div>
            <div>
                <label class="form-label" for="about">About text</label>
                <textarea class="form-control" id="about" name="about_text" rows="3" required>{{ old('about_text', $settings->about_text) }}</textarea>
            </div>
        </div>

        <div class="sc-card p-lg">
            <h2 class="small fw-bold text-slate-800 pb-2 mb-0">Platform Controls</h2>
            <div class="divide-y">
                @foreach ([
                    ['maintenance_mode', 'Maintenance mode', 'Show a maintenance banner on the public site.'],
                    ['allow_registration', 'Allow new registrations', 'Let new users create StudyCirclePak accounts.'],
                    ['allow_submissions', 'Allow member question submissions', 'Let members submit new questions for review.'],
                ] as [$field, $label, $desc])
                    <label class="d-flex align-items-center justify-content-between gap-3 py-3 m-0" for="{{ $field }}" style="cursor: pointer;">
                        <span>
                            <span class="d-block small fw-semibold text-slate-800">{{ $label }}</span>
                            <span class="d-block small-xs text-slate-500">{{ $desc }}</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="{{ $field }}" name="{{ $field }}" value="1" @checked(old($field, $settings->$field))>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <div><button type="submit" class="btn btn-primary btn-lg">Save Settings</button></div>
    </form>
</div>
@endsection
