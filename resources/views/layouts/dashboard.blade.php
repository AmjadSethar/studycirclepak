@extends('layouts.shell', [
    'shellTitle' => 'Dashboard',
    'shellAccent' => '',
    'shellHeader' => 'partials.shell-header-dashboard',
    'shellItems' => [
        ['Dashboard', 'dashboard', 'grid-1x2'],
        ['My Practice', 'dashboard.practice', 'lightning'],
        ['Continue Learning', 'dashboard.continue', 'play-circle'],
        ['Saved Questions', 'dashboard.saved', 'bookmark'],
        ['Practice Tests', 'dashboard.practice-tests', 'journal-check'],
        ['Mock Tests', 'dashboard.mock-tests', 'file-earmark-text'],
        ['Test History', 'dashboard.history', 'clock-history'],
        ['Performance Analytics', 'dashboard.performance', 'bar-chart'],
        ['Weak Areas', 'dashboard.weak-areas', 'exclamation-triangle'],
        ['Achievements', 'dashboard.achievements', 'award'],
        ['Leaderboard', 'dashboard.leaderboard', 'trophy'],
        ['Profile', 'dashboard.profile', 'person'],
        ['Account Settings', 'dashboard.settings', 'gear'],
    ],
])

@section('title')@yield('page-title', 'Dashboard')@endsection
