@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<x-page-header
    title="Hola, {{ auth()->user()->name }}"
    subtitle="Tu resumen de retos, progreso y actividad reciente."
>
    <a href="{{ route('challenges.create') }}"
       class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
        + Nuevo reto
    </a>
    <a href="{{ route('challenges.index') }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Ver todos
    </a>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <x-ui.card class="p-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-500">Retos totales</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-500">En progreso</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['active'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-500">Completados</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['completed'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-slate-50/60 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-500">Racha activa</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['active_streak'] }}</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Retos activos</p>
                    <p class="text-xs text-slate-500">Sigue el avance y registra tu progreso diario.</p>
                </div>
                <x-ui.badge variant="info">{{ $stats['completion_rate'] }}% completado</x-ui.badge>
            </div>

            <div class="mt-4 space-y-4">
                @forelse($challenges->where('is_completed', false) as $challenge)
                    <div class="rounded-2xl border border-slate-200/60 bg-white p-4 transition hover:shadow-md">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <x-ui.badge variant="info">
                                        {{ \App\Models\Challenge::categories()[$challenge->category] }}
                                    </x-ui.badge>
                                    <x-ui.badge variant="warning">
                                        {{ \App\Models\Challenge::difficulties()[$challenge->difficulty] }}
                                    </x-ui.badge>
                                    @if(auth()->user()->isAdmin())
                                        <x-ui.badge>{{ $challenge->user?->name ?? 'Sin usuario' }}</x-ui.badge>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-lg font-semibold text-slate-900">{{ $challenge->title }}</p>
                                    <p class="text-sm text-slate-500">Racha actual: {{ $challenge->current_streak }} dias</p>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-xs text-slate-500">
                                        <span>{{ $challenge->progress_percentage }}% completado</span>
                                        <span>{{ $challenge->completed_days }}/{{ $challenge->target_days }} dias</span>
                                    </div>
                                    <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-slate-900" style="width: {{ $challenge->progress_percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @can('logProgress', $challenge)
                                    @if(!$challenge->todayLogged())
                                        <a href="{{ route('progress.create', $challenge) }}"
                                           class="rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                            Registrar hoy
                                        </a>
                                    @else
                                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                                            Listo hoy
                                        </span>
                                    @endif
                                @endcan
                                <a href="{{ route('challenges.show', $challenge) }}"
                                   class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                    Ver detalle
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center text-sm text-slate-500">
                        Aun no tienes retos activos. Crea el primero y empieza hoy.
                        <div class="mt-4">
                            <a href="{{ route('challenges.create') }}"
                               class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                                Crear reto
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="space-y-6">
        <x-ui.card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Progreso semanal</p>
                    <p class="text-xs text-slate-500">Dias completados en la ultima semana.</p>
                </div>
                <x-ui.badge>{{ $stats['completion_rate'] }}% total</x-ui.badge>
            </div>
            @php
                $maxWeekly = max(1, $weeklyProgress->max('count'));
            @endphp
            <div class="mt-4 grid grid-cols-7 gap-2">
                @foreach($weeklyProgress as $day)
                    <div class="flex flex-col items-center gap-2">
                        <div class="flex h-24 w-full items-end rounded-full bg-slate-100">
                            <div class="w-full rounded-full bg-slate-900" style="height: {{ (int) (($day['count'] / $maxWeekly) * 100) }}%"></div>
                        </div>
                        <span class="text-[11px] font-medium text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Actividad reciente</p>
                    <p class="text-xs text-slate-500">Ultimos registros de progreso.</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse($recentEntries as $entry)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200/70 bg-white px-3 py-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $entry->challenge?->title ?? 'Reto' }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $entry->progress_date->format('d M Y') }}
                                @if(auth()->user()->isAdmin() && $entry->user)
                                    · {{ $entry->user->name }}
                                @endif
                            </p>
                        </div>
                        <x-ui.badge :variant="$entry->completed ? 'success' : 'danger'">
                            {{ $entry->completed ? 'Completado' : 'Pendiente' }}
                        </x-ui.badge>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No hay actividad reciente todavia.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <p class="text-sm font-semibold text-slate-900">Categorias activas</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @forelse($categoryStats as $key => $count)
                    <x-ui.badge>{{ \App\Models\Challenge::categories()[$key] }} · {{ $count }}</x-ui.badge>
                @empty
                    <span class="text-xs text-slate-500">Sin categorias registradas.</span>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</div>
@endsection