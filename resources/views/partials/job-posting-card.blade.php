{{-- One job posting in a list. Param: $posting --}}
@php $open = $posting->isOpen(); @endphp
<a href="{{ $posting->url() }}" class="sc-card sc-card-link p-md d-block">
    <div class="d-flex align-items-start gap-3">
        <span class="icon-tile sm tone-brand flex-shrink-0"><i class="bi bi-briefcase"></i></span>
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                <h3 class="mb-0 fs-6 fw-bold text-slate-900 hover-brand">{{ $posting->title }}</h3>
                <span class="sc-badge {{ $open ? ($posting->last_date && today()->diffInDays($posting->last_date, false) <= 3 ? 'warning' : 'success') : 'neutral' }} flex-shrink-0">{{ $posting->deadlineLabel() }}</span>
            </div>
            <p class="mt-1 mb-0 small fw-semibold text-slate-600">{{ $posting->organization }}</p>
            <div class="mt-2 d-flex flex-wrap gap-3 small-xs text-slate-500">
                @if ($posting->posts)<span><i class="bi bi-people"></i> {{ number_format($posting->posts) }} {{ $posting->posts === 1 ? 'post' : 'posts' }}</span>@endif
                @if ($posting->pay_scale)<span><i class="bi bi-cash-stack"></i> {{ $posting->pay_scale }}</span>@endif
                @if ($posting->location)<span><i class="bi bi-geo-alt"></i> {{ $posting->location }}</span>@endif
                @if ($posting->testing_agency)<span><i class="bi bi-building"></i> {{ $posting->testing_agency }}</span>@endif
                @if ($posting->last_date)<span><i class="bi bi-calendar-event"></i> Last date {{ $posting->last_date->format('d M Y') }}</span>@endif
            </div>
        </div>
    </div>
</a>
