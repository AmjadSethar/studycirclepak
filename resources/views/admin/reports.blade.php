@extends('layouts.admin')

@section('page-title', 'Reports')

@section('content')
<div class="stack">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Reports</h1>
            <p class="page-sub">Platform-wide trends over the last 6 months.</p>
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-outline btn-sm"><i class="bi bi-download"></i> Export Report</a>
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-4">
        @foreach ([
            ['clipboard-check', 'tone-brand', 'Tests This Month', Ui::number($testsThisMonth)],
            ['people', 'tone-emerald', 'New Users This Month', Ui::number($newUsersThisMonth)],
            ['graph-up-arrow', 'tone-accent', 'Avg. Score', $avgScore . '%'],
            ['check-circle', 'tone-amber', 'Submission Approval Rate', $approvalRate . '%'],
        ] as [$icon, $tone, $label, $value])
            <div class="col">@include('partials.stat-tile', compact('icon', 'tone', 'label', 'value'))</div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">Test Attempts</h2>
                <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'line', 'labels' => array_column($attemptsByMonth, 'label'), 'values' => array_column($attemptsByMonth, 'value'), 'label' => 'Attempts']])</div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="sc-card p-lg h-100">
                <h2 class="card-title-sm">Revenue (Rs.)</h2>
                <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'line', 'labels' => array_column($revenueByMonth, 'label'), 'values' => array_column($revenueByMonth, 'value'), 'label' => 'Revenue']])</div>
            </div>
        </div>
    </div>

    <div class="sc-card p-lg">
        <h2 class="card-title-sm">Popular Categories</h2>
        <div class="mt-3">@include('partials.chart', ['config' => ['type' => 'hbar', 'labels' => array_column($categoryPopularity, 'subject'), 'values' => array_column($categoryPopularity, 'value'), 'tooltip' => 'Relative volume'], 'height' => 240])</div>
    </div>
</div>
@endsection
