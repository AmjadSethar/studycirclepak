@extends('layouts.dashboard')

@section('page-title', 'Test History')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">Test History</h1>
        <p class="page-sub">Every test you've completed on StudyCirclePak.</p>
    </div>
    @if ($history->isEmpty())
        @include('partials.empty-state', ['icon' => 'clock-history', 'title' => 'No tests completed yet', 'description' => 'Take your first practice or mock test to see it here.'])
    @else
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th>Test</th><th>Date</th><th>Score</th><th>Correct</th><th>Accuracy</th><th>Time Taken</th></tr></thead>
                <tbody>
                    @foreach ($history as $result)
                        <tr>
                            <td><a href="{{ route('results.show', $result) }}" class="fw-semibold text-brand">{{ $result->test_title }}</a></td>
                            <td class="text-nowrap">{{ Ui::date($result->taken_at) }}</td>
                            <td class="fw-bold text-slate-800">{{ $result->score }}%</td>
                            <td>{{ $result->correct }}/{{ $result->total_questions }}</td>
                            <td>{{ $result->accuracy }}%</td>
                            <td>{{ Ui::duration($result->time_taken_seconds) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
