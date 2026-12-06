@extends('layouts.admin')

@section('page-title', 'Admin Dashboard')

@section('content')
<div class="stack-lg">
    <div>
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-sub">An overview of StudyCirclePak's platform activity.</p>
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-4">
        @foreach ([
            ['people', 'tone-brand', 'Total Users', Ui::number($stats['totalUsers'])],
            ['activity', 'tone-emerald', 'Active Users', Ui::number($stats['activeUsers'])],
            ['patch-question', 'tone-accent', 'Total Questions', Ui::number($stats['totalQuestions'])],
            ['hourglass-split', 'tone-amber', 'Pending Questions', $stats['pendingQuestions']],
            ['list-check', 'tone-blue', 'Total Tests', $stats['totalTests']],
            ['clipboard-check', 'tone-teal', 'Completed Tests', Ui::number($stats['completedTests'])],
            ['credit-card', 'tone-rose', 'Revenue', 'Rs. ' . Ui::number($stats['revenue'])],
            ['gem', 'tone-orange', 'Memberships', Ui::number($stats['memberships'])],
        ] as [$icon, $tone, $label, $value])
            <div class="col">@include('partials.stat-tile', compact('icon', 'tone', 'label', 'value'))</div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">User Growth</h2>
                <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'line', 'labels' => $userGrowth->pluck('label'), 'values' => $userGrowth->pluck('value'), 'label' => 'Users']])</div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">Popular Categories (by question volume)</h2>
                <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'hbar', 'labels' => array_column($categoryPopularity, 'subject'), 'values' => array_column($categoryPopularity, 'value'), 'tooltip' => 'Relative volume'], 'height' => 240])</div>
            </div>
        </div>
    </div>

    <div class="sc-card p-lg">
        <h2 class="card-title-sm">Recent Activity</h2>
        <div class="mt-2 divide-y">
            @forelse ($activity as $item)
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 py-3">
                    <p class="mb-0 small text-slate-700">{{ $item->message }}</p>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="sc-badge {{ Ui::activityTone($item->type) }}">{{ $item->type }}</span>
                        <span class="small-xs text-slate-400">{{ Ui::relative($item->timestamp) }}</span>
                    </div>
                </div>
            @empty
                <p class="mb-0 py-3 small text-slate-500">No activity yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
