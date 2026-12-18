<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1220">
    <title>Placement cell · CampusPlace</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-college" x-data="{ sidebarOpen: false }">
    @php
        $pendingJobs = \App\Models\Job::whereHas('colleges', function ($q) {
            $q->where('college_id', auth()->user()->collegeAdminProfile->college_id)
              ->where('approval_status', 'pending');
        })->count();
    @endphp

    <div class="scrim" x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"></div>

    <div class="portal">
        @include('layouts.partials.sidebar', [
            'workspace' => 'Placement cell',
            'roleBadge' => 'TPO',
            'roleName' => 'College Admin',
            'nav' => [
                ['label' => 'Overview', 'route' => 'college.dashboard', 'active' => 'college.dashboard', 'icon' => 'home'],
                ['label' => 'Students', 'route' => 'college.students.index', 'active' => 'college.students.*', 'icon' => 'users'],
                ['label' => 'Job approvals', 'route' => 'college.jobs.index', 'active' => 'college.jobs.*', 'icon' => 'briefcase', 'count' => $pendingJobs],
                ['label' => 'Send announcement', 'route' => 'college.notifications.create', 'active' => 'college.notifications.*', 'icon' => 'bell'],
                ['label' => 'Company blacklist', 'route' => 'college.blacklist.index', 'active' => 'college.blacklist.*', 'icon' => 'ban'],
                ['label' => 'Reports', 'route' => 'college.reports.index', 'active' => 'college.reports.*', 'icon' => 'chart'],
            ],
        ])

        <div class="shell">
            @include('layouts.partials.topbar', [
                'workspace' => 'Placement cell',
                'roleName' => 'College Admin',
                'pageTitle' => 'Dashboard',
            ])

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
