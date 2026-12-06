<div class="empty-state">
    <span class="icon-tile"><i class="bi bi-{{ $icon }}"></i></span>
    <h3>{{ $title }}</h3>
    @if (! empty($description))<p>{{ $description }}</p>@endif
    @if (! empty($action))<div class="mt-4">{!! $action !!}</div>@endif
</div>
