<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0f172a">
        <title>{{ config('app.name', 'CampusPlace') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans text-slate-900 antialiased bg-gradient-to-br from-slate-50 via-sky-50 to-slate-100 min-h-screen">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-6 sm:py-10 px-4">
            <a href="/" class="block w-full max-w-xs sm:max-w-sm mb-4 sm:mb-6 transition-transform hover:scale-[1.02]">
                <img src="{{ asset('images/campusplace-logo.svg') }}" alt="CampusPlace" class="w-full h-auto">
            </a>

            <div class="w-full sm:max-w-md bg-white/80 backdrop-blur rounded-2xl shadow-xl shadow-slate-900/5 ring-1 ring-slate-900/5 px-5 sm:px-8 py-6 sm:py-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-500 text-center">&copy; {{ date('Y') }} CampusPlace &middot; DPDP Compliant</p>
        </div>
    </body>
</html>