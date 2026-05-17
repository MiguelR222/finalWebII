@extends('layouts.app')
@section('title', 'Editar Reto')

@section('content')
<x-page-header
    title="Editar reto"
    subtitle="Actualiza la informacion del reto y mantiene la meta al dia."
>
    <a href="{{ route('challenges.show', $challenge) }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Volver
    </a>
</x-page-header>

<x-ui.card class="p-6">
    <form method="POST" action="{{ route('challenges.update', $challenge) }}" class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        @csrf @method('PUT')

        <div class="space-y-6">
            <div>
                <label class="text-sm font-semibold text-slate-700">Titulo</label>
                <input type="text" name="title" value="{{ old('title', $challenge->title) }}"
                       class="mt-2 w-full rounded-xl border @error('title') border-rose-300 bg-rose-50 @else border-slate-200 @enderror px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('title') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea name="description" rows="4"
                          class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">{{ old('description', $challenge->description) }}</textarea>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label class="text-sm font-semibold text-slate-700">Categoria</label>
                <select name="category"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category', $challenge->category) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('category') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Dificultad</label>
                <select name="difficulty"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                    @foreach($difficulties as $key => $label)
                        <option value="{{ $key }}" {{ old('difficulty', $challenge->difficulty) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('difficulty') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Dias objetivo</label>
                <input type="number" name="target_days"
                       value="{{ old('target_days', $challenge->target_days) }}"
                       min="1" max="365"
                       class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('target_days') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Fecha de inicio</label>
                <input type="date" name="start_date"
                       value="{{ old('start_date', $challenge->start_date->toDateString()) }}"
                       class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">
                @error('start_date') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-3">
                <input type="checkbox" name="is_completed" value="1" id="is_completed"
                       {{ old('is_completed', $challenge->is_completed) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                <label for="is_completed" class="text-sm text-slate-600">Marcar como completado</label>
            </div>
        </div>

        <div class="lg:col-span-2 flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                Guardar cambios
            </button>
            <a href="{{ route('challenges.show', $challenge) }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancelar
            </a>
        </div>
    </form>
</x-ui.card>
@endsection