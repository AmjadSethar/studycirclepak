@php
    // [label, route, icon, open to moderators]. Moderators only see the review queues.
    $adminItems = [
        ['Admin Dashboard', 'admin.dashboard', 'grid-1x2', false],
        ['MCQ Management', 'admin.questions', 'list-check', false],
        ['Categories', 'admin.categories.index', 'grid', false],
        ['Subjects', 'admin.subjects.index', 'book', false],
        ['Exams', 'admin.exams.index', 'bank', false],
        ['Jobs', 'admin.jobs', 'briefcase', false],
        ['MCQ Images', 'admin.mcq-images', 'image', false],
        ['MCQ Videos', 'admin.mcq-videos', 'camera-reels', false],
        ['Assessments', 'admin.assessments.index', 'clipboard-check', false],
        ['Users', 'admin.users', 'people', false],
        ['Member Submissions', 'admin.submissions', 'inbox', true],
        ['Question Review', 'admin.review', 'shield-check', true],
        ['Reported Questions', 'admin.flags', 'flag', true],
        ['Contact Messages', 'admin.messages', 'envelope', false],
        ['Reports', 'admin.reports', 'bar-chart', false],
        ['Payments', 'admin.payments', 'credit-card', false],
        ['Memberships', 'admin.memberships', 'gem', false],
        ['Site Settings', 'admin.settings', 'gear', false],
    ];
    $isAdminUser = (bool) auth()->user()?->isAdmin();
    $adminItems = array_values(array_filter($adminItems, fn ($item) => $isAdminUser || $item[3]));
@endphp
@extends('layouts.shell', [
    'shellTitle' => $isAdminUser ? 'Admin Panel' : 'Moderation',
    'shellAccent' => 'accent',
    'shellHeader' => 'partials.shell-header-admin',
    'shellItems' => $adminItems,
])

@section('title')@yield('page-title', 'Admin Panel')@endsection
