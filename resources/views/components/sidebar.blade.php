@auth
<div class="rounded-2xl border border-slate-200/70 bg-white/90 p-4 shadow-sm">
    <div class="mb-4 flex items-center gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </span>
        <div>
            <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="space-y-1 text-sm">
        <a href="{{ route('dashboard') }}"
           class="flex items-center justify-between rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-slate-100 text-slate-900' : '' }}">
            <span>Dashboard</span>
        </a>
          <a href="{{ route('challenges.index') }}"
              class="flex items-center justify-between rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('challenges.*') || request()->routeIs('progress.*') ? 'bg-slate-100 text-slate-900' : '' }}">
            <span>Retos</span>
        </a>
        <a href="{{ route('challenges.create') }}"
           class="flex items-center justify-between rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('challenges.create') ? 'bg-slate-100 text-slate-900' : '' }}">
            <span>Nuevo reto</span>
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.index') }}"
           class="flex items-center justify-between rounded-xl px-3 py-2 text-rose-600 transition hover:bg-rose-50 {{ request()->routeIs('admin.*') ? 'bg-rose-50 text-rose-700' : '' }}">
            <span>Admin</span>
        </a>
        <a href="{{ route('admin.reports.index') }}"
           class="flex items-center justify-between rounded-xl px-3 py-2 text-rose-600 transition hover:bg-rose-50 {{ request()->routeIs('admin.reports.*') ? 'bg-rose-50 text-rose-700' : '' }}">
            <span>Generar reportes</span>
        </a>
        @endif
    </div>

    <div class="mt-6 border-t border-slate-200/70 pt-4 text-sm">
        <a href="{{ route('profile.edit') }}"
           class="block rounded-xl px-3 py-2 text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('profile.*') ? 'bg-slate-100 text-slate-900' : '' }}">
            Perfil
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-slate-600 transition hover:bg-slate-100">
                Cerrar sesion
            </button>
        </form>
    </div>
</div>
@endauth
