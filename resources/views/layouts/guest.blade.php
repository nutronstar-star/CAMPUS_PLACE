<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#4f46e5">
        <title>{{ config('app.name', 'CampusPlace') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans text-slate-900 antialiased min-h-screen bg-hero-gradient">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-6 sm:py-10 px-4">
            <a href="/" class="block w-full max-w-xs sm:max-w-sm mb-4 sm:mb-6 transition-transform hover:scale-[1.02]">
                <img src="{{ asset('images/campusplace-logo.svg') }}" alt="CampusPlace" class="w-full h-auto drop-shadow-lg">
            </a>

            <div class="w-full sm:max-w-md bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl shadow-indigo-200/40 ring-1 ring-white/80 p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-500 text-center">&copy; {{ date('Y') }} CampusPlace &middot; DPDP Compliant</p>
        </div>
    </body>
</html>
