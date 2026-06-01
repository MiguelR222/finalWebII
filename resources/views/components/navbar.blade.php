<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">CT</span>
            <div class="leading-tight">
                <p class="text-sm font-semibold text-slate-900">ChallengeTracker</p>
                <p class="text-xs text-slate-400">Programacion para Internet II</p>
            </div>
        </a>

        @auth
        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('dashboard') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Dashboard</a>
            <a href="{{ route('challenges.index') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Retos</a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.index') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-rose-600 transition hover:bg-rose-50">Admin</a>
            <a href="{{ route('admin.reports.index') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-rose-600 transition hover:bg-rose-50">Generar reportes</a>
            @endif
        </div>

        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('challenges.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-800">
                + Nuevo reto
            </a>

            <details class="relative">
                <summary class="list-none">
                    <div class="flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-xs font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </div>
                </summary>
                <div class="absolute right-0 mt-2 w-48 rounded-2xl border border-slate-200/70 bg-white/95 p-2 text-sm shadow-lg shadow-slate-200/70">
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100">Perfil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-slate-600 transition hover:bg-slate-100">
                            Cerrar sesion
                        </button>
                    </form>
                </div>
            </details>
        </div>

        <button @click="open = !open" class="md:hidden inline-flex items-center justify-center rounded-full border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        @endauth

        @guest
        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('login') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Iniciar sesion</a>
            <a href="{{ route('register') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Registrarse</a>
        </div>

        <button @click="open = !open" class="md:hidden inline-flex items-center justify-center rounded-full border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        @endguest
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-200/70 bg-white/95 px-4 py-4 md:hidden">
        @auth
        <div class="space-y-2 text-sm">
            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Dashboard</a>
            <a href="{{ route('challenges.index') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Retos</a>
            <a href="{{ route('challenges.create') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Nuevo reto</a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.index') }}" class="block rounded-xl px-3 py-2 text-rose-600 transition hover:bg-rose-50">Admin</a>
            <a href="{{ route('admin.reports.index') }}" class="block rounded-xl px-3 py-2 text-rose-600 transition hover:bg-rose-50">Generar reportes</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full rounded-xl px-3 py-2 text-left text-slate-600 transition hover:bg-slate-100">
                    Cerrar sesion
                </button>
            </form>
        </div>
        @endauth

        @guest
        <div class="space-y-2 text-sm">
            <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Iniciar sesion</a>
            <a href="{{ route('register') }}" class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100">Registrarse</a>
        </div>
        @endguest
    </div>
</nav>