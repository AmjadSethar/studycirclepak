@extends('layouts.admin')

@section('page-title', 'Memberships')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Memberships</h1>
        <p class="page-sub">Free vs Pro membership breakdown.</p>
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-3">
        <div class="col">@include('partials.stat-tile', ['icon' => 'people', 'tone' => 'tone-slate', 'label' => 'Free Members', 'value' => Ui::number($freeCount)])</div>
        <div class="col">@include('partials.stat-tile', ['icon' => 'gem', 'tone' => 'tone-accent', 'label' => 'Pro Members', 'value' => Ui::number($proMembers->count())])</div>
        <div class="col">@include('partials.stat-tile', ['icon' => 'gem', 'tone' => 'tone-brand', 'label' => 'MRR (est.)', 'value' => 'Rs. ' . Ui::number($proMembers->count() * 799)])</div>
    </div>

    <div class="sc-card p-lg">
        <h2 class="card-title-sm">Plan Comparison</h2>
        <div class="row g-3 mt-1">
            <div class="col-sm-6">
                <div class="plan-box h-100">
                    <p class="mb-0 small fw-bold text-slate-800">Free</p>
                    <p class="mt-1 mb-0 small-xs text-slate-500">1,000+ questions · 3 tests/day · Basic analytics</p>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="plan-box pro h-100">
                    <p class="mb-0 small fw-bold text-accent">Pro — Rs. 799/month</p>
                    <p class="mt-1 mb-0 small-xs text-accent">Unlimited access · Full analytics · AI Study Assistant</p>
                </div>
            </div>
        </div>
    </div>

    <div>
        <h2 class="card-title-sm mb-3">Pro Members</h2>
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>User</th><th>Status</th><th>Joined</th></tr></thead>
                <tbody>
                    @forelse ($proMembers as $u)
                        <tr>
                            <td>
                                <p class="mb-0 fw-semibold text-slate-800">{{ $u->name }}</p>
                                <p class="mb-0 small-xs text-slate-400">{{ $u->email }}</p>
                            </td>
                            <td><span class="sc-badge {{ $u->status === 'Active' ? 'success' : 'danger' }}">{{ $u->status }}</span></td>
                            <td>{{ Ui::date($u->joined_at) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-slate-400 py-4">No Pro members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
