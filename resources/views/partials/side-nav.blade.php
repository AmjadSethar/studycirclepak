<nav class="side-nav">
    @foreach ($items as [$label, $routeName, $icon])
        <a href="{{ route($routeName) }}" class="side-link {{ request()->routeIs($routeName) ? 'active' : '' }}">
            <i class="bi bi-{{ $icon }}"></i> {{ $label }}
        </a>
    @endforeach
</nav>
