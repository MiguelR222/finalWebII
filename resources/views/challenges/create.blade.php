@extends('layouts.app')
@section('title', 'Nuevo Reto')

@section('content')
<x-page-header
    title="Crear nuevo reto"
    subtitle="Define un objetivo claro y empieza a construir tu racha."
>
    <a href="{{ route('challenges.index') }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Volver
    </a>
</x-page-header>

<x-ui.card class="p-6">
    <form method="POST" action="{{ route('challenges.store') }}" class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        @csrf

        <div class="space-y-6">
            <div>
                <label class="text-sm font-semibold text-slate-700">Titulo del reto</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Ej: 30 dias sin refresco"
                       class="mt-2 w-full rounded-xl border @error('title') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('title')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea name="description" rows="4"
                          placeholder="Describe por que este reto es importante para ti."
                          class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label class="text-sm font-semibold text-slate-700">Categoria</label>
                <select name="category"
                        class="mt-2 w-full rounded-xl border @error('category') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                    <option value="">Selecciona una opcion</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Dificultad</label>
                <select name="difficulty"
                        class="mt-2 w-full rounded-xl border @error('difficulty') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                    <option value="">Selecciona una opcion</option>
                    @foreach($difficulties as $key => $label)
                        <option value="{{ $key }}" {{ old('difficulty') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('difficulty')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Dias objetivo</label>
                <input type="number" name="target_days" value="{{ old('target_days', 30) }}"
                       min="1" max="365"
                       class="mt-2 w-full rounded-xl border @error('target_days') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('target_days')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Fecha de inicio</label>
                <input type="date" name="start_date"
                       value="{{ old('start_date', today()->toDateString()) }}"
                       min="{{ today()->toDateString() }}"
                       class="mt-2 w-full rounded-xl border @error('start_date') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('start_date')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="lg:col-span-2 flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                Crear reto
            </button>
            <a href="{{ route('challenges.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancelar
            </a>
        </div>
    </form>
</x-ui.card>
@endsection