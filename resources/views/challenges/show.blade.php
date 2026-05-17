@extends('layouts.app')
@section('title', $challenge->title)

@section('content')
<x-page-header
    title="{{ $challenge->title }}"
    subtitle="{{ \App\Models\Challenge::categories()[$challenge->category] }} · {{ \App\Models\Challenge::difficulties()[$challenge->difficulty] }} · {{ $challenge->target_days }} dias"
>
    <a href="{{ route('challenges.index') }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Volver
    </a>
    @can('logProgress', $challenge)
        @if(!$todayLogged && !$challenge->is_completed)
            <a href="{{ route('progress.create', $challenge) }}"
               class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Registrar hoy
            </a>
        @endif
    @endcan
    <a href="{{ route('progress.index', $challenge) }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Ver historial
    </a>
    @can('update', $challenge)
        <a href="{{ route('challenges.edit', $challenge) }}"
           class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Editar
        </a>
        @if(!$challenge->is_completed)
            <form method="POST" action="{{ route('challenges.complete', $challenge) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Marcar completo
                </button>
            </form>
        @endif
    @endcan
    @can('delete', $challenge)
        <form method="POST" action="{{ route('challenges.destroy', $challenge) }}"
              onsubmit="return confirm('¿Eliminar este reto y todo su progreso?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100">
                Eliminar
            </button>
        </form>
    @endcan
</x-page-header>

<div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
    <div class="space-y-6">
        <x-ui.card class="p-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4 text-center">
                    <p class="text-xs font-semibold uppercase text-slate-500">Racha actual</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $challenge->current_streak }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4 text-center">
                    <p class="text-xs font-semibold uppercase text-slate-500">Dias completados</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $challenge->completed_days }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4 text-center">
                    <p class="text-xs font-semibold uppercase text-slate-500">Progreso</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $challenge->progress_percentage }}%</p>
                </div>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Progreso hacia la meta</span>
                    <span>{{ $challenge->completed_days }} / {{ $challenge->target_days }} dias</span>
                </div>
                <div class="mt-2 h-3 w-full rounded-full bg-slate-100">
                    <div class="h-3 rounded-full bg-slate-900" style="width: {{ $challenge->progress_percentage }}%"></div>
                </div>
                @if($challenge->is_completed)
                    <p class="mt-3 text-sm font-semibold text-emerald-600">Reto completado.</p>
                @elseif($todayLogged)
                    <p class="mt-3 text-sm text-slate-500">Ya registraste tu progreso de hoy.</p>
                @endif
            </div>
        </x-ui.card>

        @if($challenge->description)
        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Descripcion</p>
            <p class="mt-2 text-sm text-slate-600">{{ $challenge->description }}</p>
        </x-ui.card>
        @endif

        <x-ui.card class="overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Historial reciente</p>
                    <p class="text-xs text-slate-500">Ultimos registros del reto.</p>
                </div>
                <a href="{{ route('progress.index', $challenge) }}"
                   class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Ver todo
                </a>
            </div>
            @if($entries->isEmpty())
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    Aun no hay registros de progreso.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($entries as $entry)
                        <div class="flex items-start justify-between px-6 py-4">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $entry->progress_date->format('d M Y') }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $entry->notes ?? 'Sin notas' }}</p>
                            </div>
                            <x-ui.badge :variant="$entry->completed ? 'success' : 'danger'">
                                {{ $entry->completed ? 'Completado' : 'Pendiente' }}
                            </x-ui.badge>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-4">{{ $entries->links() }}</div>
            @endif
        </x-ui.card>
    </div>

    <div class="space-y-6">
        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Detalles</p>
            <div class="mt-3 space-y-2 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Inicio</span>
                    <span class="font-medium text-slate-900">{{ $challenge->start_date->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Fin estimado</span>
                    <span class="font-medium text-slate-900">{{ $challenge->end_date?->format('d M Y') ?? 'Sin fecha' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Meta</span>
                    <span class="font-medium text-slate-900">{{ $challenge->target_days }} dias</span>
                </div>
                @if(auth()->user()->isAdmin() && $challenge->user)
                    <div class="flex items-center justify-between">
                        <span>Responsable</span>
                        <span class="font-medium text-slate-900">{{ $challenge->user->name }}</span>
                    </div>
                @endif
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Proxima accion</p>
            <p class="mt-2 text-sm text-slate-500">Recuerda registrar tu avance diario para mantener la racha activa.</p>
            @can('logProgress', $challenge)
                @if(!$todayLogged && !$challenge->is_completed)
                    <a href="{{ route('progress.create', $challenge) }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                        Registrar progreso
                    </a>
                @endif
            @endcan
        </x-ui.card>
    </div>
</div>
@endsection