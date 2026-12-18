@php
    $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->where('read_status', false)
        ->latest()
        ->take(10)
        ->get();
    $initials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<header class="topbar">
    <div class="topbar__left">
        <button type="button" class="icon-btn topbar__menu" @click="sidebarOpen = true" aria-label="Open navigation">
            <x-icon name="menu" />
        </button>
        <div>
            <p class="topbar__eyebrow">{{ $workspace }}</p>
            <h1 class="topbar__title">@yield('page-title', $pageTitle ?? 'Dashboard')</h1>
        </div>
    </div>

    <div class="topbar__actions">
        <div class="notif" x-data="{ open: false }" @click.outside="open = false">
            <button type="button" class="icon-btn notif__trigger" @click="open = !open" aria-label="Notifications" :aria-expanded="open">
                <x-icon name="bell" />
                @if ($unreadNotifications->count() > 0)
                    <span class="notif__badge">{{ $unreadNotifications->count() }}</span>
                @endif
            </button>

            <div class="notif__panel" x-show="open" x-cloak x-transition.origin.top.right>
                <div class="notif__head">
                    <h3>Notifications</h3>
                    @if ($unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.mark-all') }}" method="POST">
                            @csrf
                            <button type="submit">Mark all read</button>
                        </form>
                    @endif
                </div>
                <div class="notif__list">
                    @forelse ($unreadNotifications as $notif)
                        <a href="{{ route('notifications.read', $notif->id) }}" class="notif__item">
                            <span class="notif__item-top">
                                <span class="notif__item-title">{{ $notif->title }}</span>
                                <span class="notif__item-time">{{ $notif->created_at->diffForHumans(null, true) }}</span>
                            </span>
                            <span class="notif__item-text">{{ $notif->message }}</span>
                        </a>
                    @empty
                        <p class="notif__empty">You're all caught up.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="user-chip">
            <div class="user-chip__meta">
                <span class="user-chip__name">{{ auth()->user()->name }}</span>
                <span class="user-chip__role">{{ $roleName }}</span>
            </div>
            <span class="avatar">{{ $initials }}</span>
        </div>
    </div>
</header>
