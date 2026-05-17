<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ChallengeTracker') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <div class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-24 right-12 h-64 w-64 rounded-full bg-sky-200/40 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-emerald-200/40 blur-3xl"></div>
            </div>

            <div class="relative z-10 w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 text-sm font-semibold text-slate-700">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-white">
                        CT
                    </span>
                    <span>ChallengeTracker</span>
                </a>

                <div class="mb-4 flex flex-wrap items-center justify-center gap-3 text-sm">
                    <a href="{{ route('login') }}" class="font-medium text-slate-600 hover:text-slate-900">Iniciar sesion</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline">Crear cuenta</a>
                </div>

                <div class="rounded-2xl border border-slate-200/70 bg-white/90 p-6 shadow-lg shadow-slate-200/60 backdrop-blur">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
