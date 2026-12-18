<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1220">
    <title>National oversight · CampusPlace</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-super" x-data="{ sidebarOpen: false }">
    @php
        $pendingColleges = \App\Models\College::where('status', 'pending')->count();
        $pendingCompanies = \App\Models\Company::where('status', 'pending')->count();
    @endphp

    <div class="scrim" x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"></div>

    <div class="portal">
        @include('layouts.partials.sidebar', [
            'workspace' => 'National oversight',
            'roleBadge' => 'SA',
            'roleName' => 'Super Admin',
            'nav' => [
                ['label' => 'Overview', 'route' => 'super.dashboard', 'active' => 'super.dashboard', 'icon' => 'home'],
                ['label' => 'Colleges', 'route' => 'super.colleges.index', 'active' => 'super.colleges.*', 'icon' => 'graduation', 'count' => $pendingColleges],
                ['label' => 'Companies', 'route' => 'super.companies.index', 'active' => 'super.companies.*', 'icon' => 'briefcase', 'count' => $pendingCompanies],
                ['label' => 'Blacklist', 'route' => 'super.blacklist.index', 'active' => 'super.blacklist.*', 'icon' => 'ban'],
                ['label' => 'National reports', 'route' => 'super.reports.index', 'active' => 'super.reports.*', 'icon' => 'chart'],
                ['label' => 'Audit logs', 'route' => 'super.audit.index', 'active' => 'super.audit.*', 'icon' => 'list'],
            ],
        ])

        <div class="shell">
            @include('layouts.partials.topbar', [
                'workspace' => 'National oversight',
                'roleName' => 'Super Admin',
                'pageTitle' => 'Dashboard',
            ])

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
