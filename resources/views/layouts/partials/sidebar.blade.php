@php
    $initials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<aside class="sidebar" :class="{ 'is-open': sidebarOpen }" aria-label="Main navigation">
    <div class="sidebar__brand">
        <a href="{{ route('dashboard') }}" class="brand-lockup">
            <span class="brand-mark">
                <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
            </span>
            <span class="brand-text">
                <span class="brand-name">Campus<span>Place</span></span>
                <span class="brand-sub">{{ $workspace }}</span>
            </span>
        </a>
        <span class="role-chip">{{ $roleBadge }}</span>
    </div>

    <p class="sidebar__label">Workspace</p>

    <nav class="sidebar__nav">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}"
               class="sidenav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}"
               @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                <x-icon :name="$item['icon']" />
                <span>{{ $item['label'] }}</span>
                @isset($item['count'])
                    @if ($item['count'] > 0)
                        <span class="sidenav-count">{{ $item['count'] }}</span>
                    @endif
                @endisset
            </a>
        @endforeach
    </nav>

    <div class="sidebar__foot">
        <div class="sidebar-user">
            <span class="avatar avatar--sm">{{ $initials }}</span>
            <div>
                <p class="sidebar-user__name">{{ auth()->user()->name }}</p>
                <p class="sidebar-user__role">{{ $roleName }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <x-icon name="logout" />
                <span>Log out</span>
            </button>
        </form>
    </div>
</aside>
