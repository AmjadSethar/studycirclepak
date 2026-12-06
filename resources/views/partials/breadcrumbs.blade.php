{{-- @include('partials.breadcrumbs', ['crumbs' => [['Home', url], ['MCQs', url], ['Current page', null]]]) --}}
<nav aria-label="Breadcrumb" class="small text-slate-500 mb-3">
    <ol class="list-unstyled d-flex flex-wrap align-items-center gap-1 mb-0">
        @foreach ($crumbs as $i => [$label, $url])
            @if ($i > 0)<li aria-hidden="true"><i class="bi bi-chevron-right small-xs text-slate-400"></i></li>@endif
            <li class="text-truncate" style="max-width: 16rem">
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="text-slate-500">{{ $label }}</a>
                @else
                    <span class="text-slate-700 fw-semibold" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => array_filter([
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] ?? url()->current(),
    ]))->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
