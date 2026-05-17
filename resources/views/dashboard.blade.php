@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<x-page-header
    title="Dashboard"
    subtitle="Este es un layout base de respaldo para el dashboard."
>
    <a href="{{ route('dashboard') }}"
       class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
        Ir al dashboard principal
    </a>
</x-page-header>

<x-ui.card class="p-6">
    <p class="text-sm text-slate-600">
        Esta vista se mantiene solo como respaldo. El dashboard principal usa la ruta
        <span class="font-semibold text-slate-900">/dashboard</span> con datos completos.
    </p>
</x-ui.card>
@endsection
