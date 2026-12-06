@php
    $tabs = ['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'allTime' => 'All Time'];
    $medals = ['text-amber', 'text-slate-400', 'text-warning'];
@endphp
@include('partials.section-heading', [
    'h1' => true, 'eyebrow' => 'Community', 'title' => 'Leaderboard',
    'description' => 'See how you stack up against the StudyCirclePak community.',
    'action' => view('partials.leaderboard-tabs', ['tabs' => $tabs, 'period' => $period])->render(),
])
<div class="mt-4">
    @if (count($entries) === 0)
        @include('partials.empty-state', ['icon' => 'trophy', 'title' => 'No results for this period yet', 'description' => 'Complete a test to get on the board.'])
    @else
        <div class="sc-table-wrap">
            <table class="sc-table">
                <thead><tr><th style="width:4rem">Rank</th><th>User</th><th>Score</th><th>Tests Completed</th><th>Accuracy</th></tr></thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr class="{{ $entry['isCurrentUser'] ? 'highlight' : '' }}">
                            <td>
                                @if ($entry['rank'] <= 3)
                                    <span class="fw-bold {{ $medals[$entry['rank'] - 1] }}"><i class="bi {{ $entry['rank'] === 1 ? 'bi-trophy-fill' : 'bi-award-fill' }}"></i> {{ $entry['rank'] }}</span>
                                @else
                                    <span class="fw-semibold text-slate-500">{{ $entry['rank'] }}</span>
                                @endif
                            </td>
                            <td class="{{ $entry['isCurrentUser'] ? 'fw-bold text-brand' : 'fw-medium' }}">{{ $entry['username'] }}</td>
                            <td class="fw-semibold text-slate-800">{{ Ui::number($entry['score']) }}</td>
                            <td>{{ $entry['testsCompleted'] }}</td>
                            <td>{{ $entry['accuracy'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
