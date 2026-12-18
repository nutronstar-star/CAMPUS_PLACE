@php
    $initials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<header class="site-header" x-data="{ mobileOpen: false }">
    <div class="site-header__inner">
        <a href="{{ route('dashboard') }}" class="site-brand">
            <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
            <span>Campus<em>Place</em></span>
        </a>

        <nav class="site-nav site-nav--desktop" aria-label="Primary">
            <a href="{{ route('dashboard') }}" class="site-nav__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="site-nav__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Profile</a>

            <div class="dropdown" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="user-menu-btn" @click="open = ! open" :aria-expanded="open">
                    <span class="avatar avatar--sm">{{ $initials }}</span>
                    <span class="user-menu-btn__name">{{ auth()->user()->name }}</span>
                    <x-icon name="chevron-down" class="ic--sm" />
                </button>

                <div x-show="open" x-cloak x-transition.origin.top.right class="dropdown__menu">
                    <div class="dropdown__meta">
                        <p class="dropdown__meta-name">{{ auth()->user()->name }}</p>
                        <p class="dropdown__meta-mail">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dropdown__item">{{ __('Profile') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown__item dropdown__item--danger">{{ __('Log out') }}</button>
                    </form>
                </div>
            </div>
        </nav>

        <button type="button" class="icon-btn site-menu-btn" @click="mobileOpen = ! mobileOpen" aria-label="Toggle navigation">
            <x-icon name="menu" />
        </button>
    </div>

    <div class="app-mobile" x-show="mobileOpen" x-cloak x-transition.origin.top @click.outside="mobileOpen = false">
        <a href="{{ route('dashboard') }}" class="app-mobile__link">Dashboard</a>
        <a href="{{ route('profile.edit') }}" class="app-mobile__link">Profile</a>
        <div class="app-mobile__user">
            <span class="avatar avatar--sm">{{ $initials }}</span>
            <div>
                <p class="dropdown__meta-name">{{ auth()->user()->name }}</p>
                <p class="dropdown__meta-mail">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn--danger btn--block">{{ __('Log out') }}</button>
        </form>
    </div>
</header>
