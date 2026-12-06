{{-- @include('partials.section-heading', ['eyebrow' => ..., 'title' => ..., 'description' => ..., 'center' => false, 'h1' => false, 'action' => html]) --}}
@php $tag = ($h1 ?? false) ? 'h1' : 'h2'; $center = $center ?? false; @endphp
<div class="d-flex flex-column gap-3 {{ $center ? 'align-items-center text-center' : 'flex-sm-row align-items-sm-end justify-content-sm-between' }}">
    <div class="{{ $center ? 'mx-auto' : '' }} max-w-2xl">
        @if (! empty($eyebrow))<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <{{ $tag }} class="section-title mb-0">{{ $title }}</{{ $tag }}>
        @if (! empty($description))<p class="section-desc">{{ $description }}</p>@endif
    </div>
    @if (! empty($action))<div class="flex-shrink-0">{!! $action !!}</div>@endif
</div>
