@extends('layouts.admin')

@section('page-title', 'Payments')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Payments</h1>
        <p class="page-sub">Recent Pro membership transactions.</p>
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-3">
        <div class="col">@include('partials.stat-tile', ['icon' => 'credit-card', 'tone' => 'tone-brand', 'label' => 'Revenue', 'value' => 'Rs. ' . Ui::number($revenue)])</div>
        <div class="col">@include('partials.stat-tile', ['icon' => 'credit-card', 'tone' => 'tone-emerald', 'label' => 'Successful Payments', 'value' => $paidCount])</div>
        <div class="col">@include('partials.stat-tile', ['icon' => 'credit-card', 'tone' => 'tone-rose', 'label' => 'Refunds', 'value' => $refundCount])</div>
    </div>

    @if ($payments->isEmpty())
        <p class="sc-card p-lg text-center small text-slate-500 mb-0">No payment records yet — there's no purchase flow wired up yet, so this list stays empty until real Pro upgrades happen.</p>
    @else
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>User</th><th>Plan</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($payments as $p)
                        <tr>
                            <td>
                                <p class="mb-0 fw-semibold text-slate-800">{{ $p->user?->name ?? $p->customer_name ?? 'Deleted user' }}</p>
                                <p class="mb-0 small-xs text-slate-400">{{ $p->user?->email ?? 'Account deleted' }}</p>
                            </td>
                            <td>{{ $p->plan }}</td>
                            <td class="fw-semibold text-slate-800">Rs. {{ Ui::number($p->amount) }}</td>
                            <td class="text-nowrap">{{ Ui::date($p->created_at) }}</td>
                            <td><span class="sc-badge {{ $p->status === 'Paid' ? 'success' : ($p->status === 'Refunded' ? 'warning' : 'danger') }}">{{ $p->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
