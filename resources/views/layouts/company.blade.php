<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1220">
    <title>Recruiter portal · CampusPlace</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-company" x-data="{ sidebarOpen: false }">
    @php
        $activeJobs = auth()->user()->companyProfile
            ? auth()->user()->companyProfile->jobs()->where('status', 'active')->count()
            : 0;
    @endphp

    <div class="scrim" x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"></div>

    <div class="portal">
        @include('layouts.partials.sidebar', [
            'workspace' => 'Recruiter portal',
            'roleBadge' => 'CO',
            'roleName' => 'Company',
            'nav' => [
                ['label' => 'Overview', 'route' => 'company.dashboard', 'active' => 'company.dashboard', 'icon' => 'home'],
                ['label' => 'My jobs', 'route' => 'company.jobs.index', 'active' => ['company.jobs.index', 'company.jobs.applicants'], 'icon' => 'briefcase', 'count' => $activeJobs],
                ['label' => 'Post a job', 'route' => 'company.jobs.create', 'active' => 'company.jobs.create', 'icon' => 'plus'],
            ],
        ])

        <div class="shell">
            @include('layouts.partials.topbar', [
                'workspace' => 'Recruiter portal',
                'roleName' => 'Company',
                'pageTitle' => 'Dashboard',
            ])

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
