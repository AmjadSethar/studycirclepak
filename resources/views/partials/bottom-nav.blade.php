<nav class="bottom-nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house"></i>Home</a>
    <a href="{{ route('mcqs') }}" class="{{ request()->routeIs('mcqs') ? 'active' : '' }}"><i class="bi bi-book"></i>MCQs</a>
    <a href="{{ route('search') }}" class="{{ request()->routeIs('search') ? 'active' : '' }}"><i class="bi bi-search"></i>Search</a>
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i>Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}"><i class="bi bi-person"></i>Log In</a>
    @endauth
</nav>
