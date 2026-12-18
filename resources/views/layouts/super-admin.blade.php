<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <title>CampusPlace — Super Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-transition.opacity.duration.200ms
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
         @click="sidebarOpen = false"></div>

    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        <aside class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-slate-900 to-slate-950 text-white flex flex-col shadow-2xl lg:shadow-none transform transition-transform duration-300 ease-out"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="h-16 flex items-center px-5 border-b border-white/5">
                <img src="{{ asset('images/campusplace-icon.svg') }}" alt="" class="h-8 w-8 mr-2">
                <span class="text-lg font-bold text-indigo-400">CampusPlace</span>
                <span class="ml-auto text-[10px] bg-indigo-500 text-white px-2 py-0.5 rounded-full font-semibold uppercase tracking-wide">SA</span>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('super.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="truncate">Dashboard</span>
                </a>
                <a href="{{ route('super.colleges.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.colleges.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-4-3l4 3 4-3"/>
                    </svg>
                    <span class="truncate">College Verification</span>
                </a>
                <a href="{{ route('super.companies.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.companies.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-6 0H3m2 0h4m0-8h4v8H9v-8z"/>
                    </svg>
                    <span class="truncate">Company Approvals</span>
                </a>
                <a href="{{ route('super.blacklist.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.blacklist.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                    <span class="truncate">Blacklist</span>
                </a>
                <a href="{{ route('super.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.reports.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V9m3 8v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span class="truncate">National Reports</span>
                </a>
                <a href="{{ route('super.audit.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('super.audit.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="truncate">Audit Logs</span>
                </a>
            </nav>
            <div class="p-3 border-t border-white/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-rose-400 hover:bg-rose-500/10 rounded-lg text-sm font-medium transition-colors">Logout</button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">

            <header class="h-16 bg-gradient-to-r from-indigo-600 to-indigo-700 flex items-center justify-between px-4 lg:px-8 shrink-0 shadow-sm">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-white hover:bg-indigo-500 rounded-lg transition" aria-label="Open menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/campusplace-icon.svg') }}" alt="" class="h-6 w-6">
                        <h2 class="text-base lg:text-xl font-semibold text-white truncate">National Oversight</h2>
                    </div>
                </div>
                <div class="flex items-center gap-1 lg:gap-3">
                    <span class="hidden md:inline text-sm text-slate-500">Signed in as <strong class="text-slate-800">{{ auth()->user()->name }}</strong></span>
                    @php
                        $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())->where('read_status', false)->latest()->take(10)->get();
                    @endphp
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition" aria-label="Notifications">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3C7.7 6.2 6 8.4 6 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($unreadNotifications->count() > 0)
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] inline-flex items-center justify-center px-1 text-[10px] font-bold text-white bg-rose-500 rounded-full ring-2 ring-white">{{ $unreadNotifications->count() }}</span>
                            @endif
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-1rem)] bg-white rounded-xl shadow-2xl ring-1 ring-slate-900/5 z-50 overflow-hidden"
                            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 bg-slate-50">
                                <span class="text-sm font-semibold text-slate-700">Notifications</span>
                                @if($unreadNotifications->count() > 0)
                                    <form action="{{ route('notifications.mark-all') }}" method="POST">
                                        @csrf
                                        <button class="text-xs font-medium text-indigo-600 hover:underline">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                @forelse($unreadNotifications as $notif)
                                    <a href="{{ route('notifications.read', $notif->id) }}" class="block px-4 py-3 border-b border-slate-100 hover:bg-slate-50 transition">
                                        <div class="flex justify-between gap-3">
                                            <p class="text-sm font-medium text-slate-900">{{ $notif->title }}</p>
                                            <span class="text-[10px] text-slate-400 shrink-0">{{ $notif->created_at->diffForHumans(null, true) }}</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $notif->message }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-10 text-center text-sm text-slate-500">You're all caught up</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="h-9 w-9 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-[11px] font-bold ring-2 ring-white shadow">SA</div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
