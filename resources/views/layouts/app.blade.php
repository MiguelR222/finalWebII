<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ChallengeTracker') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-32 right-0 h-72 w-72 rounded-full bg-sky-200/40 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-emerald-200/40 blur-3xl"></div>
        </div>

        @include('layouts.navigation')

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 py-8 lg:grid-cols-[240px_1fr]">
                @auth
                <aside class="hidden lg:block">
                    @include('components.sidebar')
                </aside>
                @endauth

                <main class="min-w-0">
                    @include('components.alert')
                    @isset($header)
                        <div class="mb-6">
                            {{ $header }}
                        </div>
                    @endisset
                    <div class="animate-fade-up">
                        @yield('content')
                        @isset($slot)
                            {{ $slot }}
                        @endisset
                    </div>
                </main>
            </div>
        </div>

        <footer class="mt-8 border-t border-slate-200/70 py-6 text-center text-xs text-slate-400">
            © {{ date('Y') }} ChallengeTracker — Programacion para Internet II
        </footer>

        @auth
        <a href="{{ route('challenges.create') }}"
           class="fixed bottom-6 right-6 z-20 inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:-translate-y-0.5 hover:bg-slate-800 lg:hidden">
            + Nuevo reto
        </a>
        @endauth
    </div>
</body>
</html>