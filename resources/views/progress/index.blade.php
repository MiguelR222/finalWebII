@extends('layouts.app')
@section('title', 'Historial de progreso')

@section('content')
<x-page-header
    title="Historial de progreso"
    subtitle="{{ $challenge->title }}"
>
    <a href="{{ route('challenges.show', $challenge) }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Volver al reto
    </a>
    @can('logProgress', $challenge)
        @if(!$challenge->todayLogged() && !$challenge->is_completed)
            <a href="{{ route('progress.create', $challenge) }}"
               class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Registrar hoy
            </a>
        @endif
    @endcan
</x-page-header>

<div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
    <div class="space-y-6">
        <x-ui.card class="overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-4">
                <p class="text-sm font-semibold text-slate-900">Registros de progreso</p>
                <p class="text-xs text-slate-500">Cada dia cuenta para tu objetivo.</p>
            </div>

            @if($entries->isEmpty())
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    Aun no hay registros para este reto.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($entries as $entry)
                        <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $entry->progress_date->format('d M Y') }}</p>
                                <p class="text-xs text-slate-500">{{ $entry->notes ?? 'Sin notas' }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :variant="$entry->completed ? 'success' : 'danger'">
                                    {{ $entry->completed ? 'Completado' : 'Pendiente' }}
                                </x-ui.badge>
                                @can('logProgress', $challenge)
                                    <a href="{{ route('progress.edit', [$challenge, $entry]) }}"
                                       class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('progress.destroy', [$challenge, $entry]) }}"
                                          onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="rounded-full border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                            Eliminar
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-4">
                    {{ $entries->links() }}
                </div>
            @endif
        </x-ui.card>
    </div>

    <div class="space-y-6">
        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Resumen del reto</p>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Racha actual</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->current_streak }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Dias completados</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->completed_days }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Progreso</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->progress_percentage }}%</span>
                </div>
            </div>
            <div class="mt-4 h-2 w-full rounded-full bg-slate-100">
                <div class="h-2 rounded-full bg-slate-900" style="width: {{ $challenge->progress_percentage }}%"></div>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Detalles clave</p>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Inicio</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->start_date->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Fin estimado</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->end_date?->format('d M Y') ?? 'Sin fecha' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Meta</span>
                    <span class="font-semibold text-slate-900">{{ $challenge->target_days }} dias</span>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>
@endsection
