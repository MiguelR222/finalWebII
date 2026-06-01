@extends('layouts.app')
@section('title', 'Reportes')

@section('content')
<x-page-header
    title="Generar reportes"
    subtitle="Panorama completo de usuarios, retos y progreso."
>
    @php
        $exportQuery = array_filter($filters, fn ($value) => $value !== null && $value !== '');
    @endphp
    <a href="{{ route('admin.reports.pdf', $exportQuery) }}"
       class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
        Exportar PDF
    </a>
</x-page-header>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Usuarios</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['users'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Retos</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['challenges'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Activos</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['active'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Completados</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['completed'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Fallidos</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['failed'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-4 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Registros</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['entries'] }}</p>
    </x-ui.card>
</div>

<x-ui.card class="mt-6 p-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="grid gap-4 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="text-xs font-semibold uppercase text-slate-500">Buscar</label>
            <input type="text" name="q" value="{{ $filters['q'] }}"
                   placeholder="Buscar por usuario o reto"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-900 focus:ring-slate-900">
        </div>
        <div>
            <label class="text-xs font-semibold uppercase text-slate-500">Usuario</label>
            <select name="user_id"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">Todos</option>
                @foreach($userOptions as $userOption)
                    <option value="{{ $userOption->id }}" {{ (string) $filters['user_id'] === (string) $userOption->id ? 'selected' : '' }}>
                        {{ $userOption->name }} · {{ $userOption->email }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold uppercase text-slate-500">Categoria</label>
            <select name="category"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">Todas</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ $filters['category'] === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold uppercase text-slate-500">Dificultad</label>
            <select name="difficulty"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">Todas</option>
                @foreach($difficulties as $key => $label)
                    <option value="{{ $key }}" {{ $filters['difficulty'] === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold uppercase text-slate-500">Estado</label>
            <select name="status"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">Todos</option>
                @foreach($statusOptions as $key => $label)
                    <option value="{{ $key }}" {{ $filters['status'] === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-6 flex flex-wrap items-center gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                Aplicar filtros
            </button>
            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Limpiar
            </a>
        </div>
    </form>
</x-ui.card>

@php
    $statusVariants = [
        'completed' => 'success',
        'ongoing' => 'info',
        'failed' => 'danger',
        'abandoned' => 'warning',
    ];
@endphp

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <x-ui.card class="p-6">
        <p class="text-sm font-semibold text-slate-900">Estados</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach($statusOptions as $key => $label)
                <x-ui.badge :variant="$statusVariants[$key] ?? 'slate'">
                    {{ $label }} · {{ $summary['statuses'][$key] ?? 0 }}
                </x-ui.badge>
            @endforeach
        </div>
    </x-ui.card>
    <x-ui.card class="p-6">
        <p class="text-sm font-semibold text-slate-900">Categorias</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @forelse($summary['categories'] as $key => $count)
                <x-ui.badge>{{ $categories[$key] ?? $key }} · {{ $count }}</x-ui.badge>
            @empty
                <span class="text-xs text-slate-500">Sin categorias registradas.</span>
            @endforelse
        </div>
    </x-ui.card>
    <x-ui.card class="p-6">
        <p class="text-sm font-semibold text-slate-900">Dificultades</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @forelse($summary['difficulties'] as $key => $count)
                <x-ui.badge>{{ $difficulties[$key] ?? $key }} · {{ $count }}</x-ui.badge>
            @empty
                <span class="text-xs text-slate-500">Sin dificultades registradas.</span>
            @endforelse
        </div>
    </x-ui.card>
</div>

<div class="mt-6 space-y-6">
    @forelse($users as $user)
        <x-ui.card class="overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <x-ui.badge :variant="$user->role === 'admin' ? 'danger' : 'info'">
                        {{ $user->role }}
                    </x-ui.badge>
                    <span class="text-slate-500">Retos: {{ $user->challenges->count() }}</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[1200px] w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                        <tr>
                            <th class="px-4 py-3 text-left">Reto</th>
                            <th class="px-4 py-3 text-left">Categoria</th>
                            <th class="px-4 py-3 text-left">Dificultad</th>
                            <th class="px-4 py-3 text-left">Inicio</th>
                            <th class="px-4 py-3 text-left">Fin</th>
                            <th class="px-4 py-3 text-left">Racha</th>
                            <th class="px-4 py-3 text-left">Progreso</th>
                            <th class="px-4 py-3 text-left">Cumplimiento (%)</th>
                            <th class="px-4 py-3 text-left">Estado</th>
                            <th class="px-4 py-3 text-left">Entradas</th>
                            <th class="px-4 py-3 text-left">Ultimo avance</th>
                            <th class="px-4 py-3 text-left">Notas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($user->challenges as $challenge)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $challenge->title }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $categories[$challenge->category] ?? $challenge->category }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-ui.badge variant="warning">
                                        {{ $difficulties[$challenge->difficulty] ?? $challenge->difficulty }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->start_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->end_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->current_streak }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-20 rounded-full bg-slate-100">
                                            <div class="h-2 rounded-full bg-slate-900" style="width: {{ $challenge->progress_percentage }}%"></div>
                                        </div>
                                        <span class="text-xs text-slate-500">{{ $challenge->progress_percentage }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->progress_percentage }}%</td>
                                <td class="px-4 py-3">
                                    <x-ui.badge :variant="$challenge->status_variant">
                                        {{ $challenge->status_label }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->progress_entries_count ?? 0 }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $challenge->last_progress_date ? $challenge->last_progress_date->format('d/m/Y') : 'Sin registros' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $challenge->notes_entries_count ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-6 py-8 text-center text-slate-500">
                                    Sin retos para este usuario.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    @empty
        <x-ui.card class="p-8 text-center text-slate-500">
            No hay usuarios para mostrar con los filtros actuales.
        </x-ui.card>
    @endforelse
</div>
@endsection
