<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1220">
    <title>{{ config('app.name', 'CampusPlace') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-public">
    <div class="auth">
        <aside class="auth__aside">
            <div>
                <a href="{{ url('/') }}" class="auth__brand">
                    <span class="brand-mark">
                        <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
                    </span>
                    <span class="brand-text">
                        <span class="brand-name">Campus<span>Place</span></span>
                        <span class="brand-sub">National placement network</span>
                    </span>
                </a>

                <h2 class="auth__headline">Where India's colleges meet <span>India's recruiters</span>.</h2>
                <p class="auth__lead">One secure platform for the entire campus recruitment lifecycle — from college verification to offer acceptance.</p>

                <div class="auth__points">
                    <div class="auth__point">
                        <x-icon name="shield" />
                        <span>AICTE / UGC verified colleges and companies</span>
                    </div>
                    <div class="auth__point">
                        <x-icon name="lock" />
                        <span>DPDP-compliant consent, isolation and audit trails</span>
                    </div>
                    <div class="auth__point">
                        <x-icon name="sparkles" />
                        <span>Free for colleges and students — always</span>
                    </div>
                </div>
            </div>

            <div class="auth__aside-foot">
                <span class="dot"></span>
                <span>All systems operational · BCA 5th semester project</span>
            </div>
        </aside>

        <main class="auth__main">
            <div class="auth__card">
                <a href="{{ url('/') }}" class="auth__logo">
                    <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
                    <span>Campus<em>Place</em></span>
                </a>

                {{ $slot }}
            </div>

            <p class="auth__foot">
                &copy; {{ date('Y') }} CampusPlace · DPDP compliant ·
                <a href="{{ url('/') }}">Back to home</a>
            </p>
        </main>
    </div>
</body>
</html>
