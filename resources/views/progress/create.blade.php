@extends('layouts.app')
@section('title', 'Registrar Progreso')

@section('content')
<x-page-header
    title="Registrar progreso"
    subtitle="Marca el avance de hoy para mantener tu racha activa."
>
    <a href="{{ route('challenges.show', $challenge) }}"
       class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Volver al reto
    </a>
</x-page-header>

<x-ui.card class="mx-auto max-w-2xl p-6">
    <div class="mb-6 rounded-2xl border border-slate-200/70 bg-slate-50 p-4">
        <p class="text-sm font-semibold text-slate-900">{{ $challenge->title }}</p>
        <p class="text-xs text-slate-500">{{ today()->format('d M Y') }}</p>
    </div>

    <form method="POST" action="{{ route('progress.store', $challenge) }}" class="space-y-6">
        @csrf

        <div>
            <label class="text-sm font-semibold text-slate-700">¿Completaste el reto hoy?</label>
            <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-600">
                    <input type="radio" name="completed" value="1"
                           {{ old('completed', '1') === '1' ? 'checked' : '' }}
                           class="h-4 w-4 text-emerald-600 focus:ring-emerald-600">
                    Si, lo logre
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-600">
                    <input type="radio" name="completed" value="0"
                           {{ old('completed') === '0' ? 'checked' : '' }}
                           class="h-4 w-4 text-rose-500 focus:ring-rose-500">
                    No, hoy no
                </label>
            </div>
            @error('completed')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">Notas del dia</label>
            <textarea name="notes" rows="4"
                      placeholder="Describe lo que paso hoy..."
                      class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:ring-slate-900">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                Guardar registro
            </button>
            <a href="{{ route('challenges.show', $challenge) }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancelar
            </a>
        </div>
    </form>
</x-ui.card>
@endsection