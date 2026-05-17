@extends('layouts.app')
@section('title', 'Retos')

@section('content')
<x-page-header
    title="Retos"
    subtitle="Gestiona todos los retos activos y completados."
>
    <a href="{{ route('challenges.create') }}"
       class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
        + Nuevo reto
    </a>
</x-page-header>

<x-ui.card class="overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">Reto</th>
                    @if(auth()->user()->isAdmin())
                        <th class="px-6 py-4 text-left">Usuario</th>
                    @endif
                    <th class="px-6 py-4 text-left">Categoria</th>
                    <th class="px-6 py-4 text-left">Dificultad</th>
                    <th class="px-6 py-4 text-left">Progreso</th>
                    <th class="px-6 py-4 text-left">Estado</th>
                    <th class="px-6 py-4 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($challenges as $challenge)
                    <tr class="transition hover:bg-slate-50/60">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-900">{{ $challenge->title }}</p>
                            <p class="text-xs text-slate-500">Racha actual: {{ $challenge->current_streak }} dias</p>
                        </td>
                        @if(auth()->user()->isAdmin())
                            <td class="px-6 py-4 text-slate-600">{{ $challenge->user?->name ?? 'Sin usuario' }}</td>
                        @endif
                        <td class="px-6 py-4 text-slate-600">
                            {{ \App\Models\Challenge::categories()[$challenge->category] }}
                        </td>
                        <td class="px-6 py-4">
                            <x-ui.badge variant="warning">
                                {{ \App\Models\Challenge::difficulties()[$challenge->difficulty] }}
                            </x-ui.badge>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-2 w-24 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-slate-900" style="width: {{ $challenge->progress_percentage }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500">{{ $challenge->progress_percentage }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($challenge->is_completed)
                                <x-ui.badge variant="success">Completado</x-ui.badge>
                            @else
                                <x-ui.badge variant="info">En progreso</x-ui.badge>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <a href="{{ route('challenges.show', $challenge) }}"
                                   class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-50">
                                    Ver
                                </a>
                                @can('update', $challenge)
                                    <a href="{{ route('challenges.edit', $challenge) }}"
                                       class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-50">
                                        Editar
                                    </a>
                                @endcan
                                @can('logProgress', $challenge)
                                    @if(!$challenge->is_completed)
                                        @if(!$challenge->todayLogged())
                                            <a href="{{ route('progress.create', $challenge) }}"
                                               class="rounded-full bg-emerald-600 px-3 py-1.5 text-white transition hover:bg-emerald-700">
                                                Registrar hoy
                                            </a>
                                        @else
                                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-emerald-700">
                                                Listo hoy
                                            </span>
                                        @endif
                                    @endif
                                @endcan
                                @can('update', $challenge)
                                    @if(!$challenge->is_completed)
                                        <form method="POST" action="{{ route('challenges.complete', $challenge) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-50">
                                                Marcar completo
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                                @can('delete', $challenge)
                                    <form method="POST" action="{{ route('challenges.destroy', $challenge) }}"
                                          onsubmit="return confirm('¿Eliminar este reto?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="rounded-full border border-rose-200 px-3 py-1.5 text-rose-600 transition hover:bg-rose-50">
                                            Eliminar
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-6 py-12 text-center text-slate-500">
                            No hay retos registrados. <a href="{{ route('challenges.create') }}" class="text-slate-900 underline">Crear un reto</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-ui.card>

<div class="mt-4">
    {{ $challenges->links() }}
</div>
@endsection