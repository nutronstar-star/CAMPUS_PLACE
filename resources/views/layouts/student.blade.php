<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1220">
    <title>Student · CampusPlace</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-student" x-data="{ sidebarOpen: false }">
    <div class="scrim" x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"></div>

    <div class="portal">
        @include('layouts.partials.sidebar', [
            'workspace' => 'Student portal',
            'roleBadge' => 'ST',
            'roleName' => 'Student',
            'nav' => [
                ['label' => 'Overview', 'route' => 'student.dashboard', 'active' => 'student.dashboard', 'icon' => 'home'],
                ['label' => 'Browse jobs', 'route' => 'student.jobs.index', 'active' => 'student.jobs.*', 'icon' => 'search'],
                ['label' => 'My applications', 'route' => 'student.applications.index', 'active' => 'student.applications.*', 'icon' => 'file-text'],
                ['label' => 'My profile', 'route' => 'student.profile.edit', 'active' => 'student.profile.*', 'icon' => 'user'],
            ],
        ])

        <div class="shell">
            @include('layouts.partials.topbar', [
                'workspace' => 'Student portal',
                'roleName' => 'Student',
                'pageTitle' => 'Dashboard',
            ])

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
