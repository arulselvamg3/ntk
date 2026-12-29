{{-- Grid / Calendar switch for the library --}}
<nav class="seg viewsw" aria-label="{{ __('View') }}">
    <a href="{{ route('portal.library') }}" class="{{ request()->routeIs('portal.library') ? 'on' : '' }}">@icon('grid') {{ __('Grid') }}</a>
    <a href="{{ route('portal.library.calendar') }}" class="{{ request()->routeIs('portal.library.calendar') ? 'on' : '' }}">@icon('calendar') {{ __('Calendar') }}</a>
</nav>
