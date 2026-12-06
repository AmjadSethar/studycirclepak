{{-- @include('partials.chart', ['config' => ['type' => 'line'|'hbar'|'donut', ...], 'height' => 220]) --}}
@once
    @push('chart')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @endpush
@endonce
<div class="chart-box" style="height: {{ $height ?? 220 }}px; {{ isset($width) ? "width: {$width}px;" : '' }}" data-chart='@json($config)'></div>
