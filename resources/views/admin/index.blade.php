@extends('layouts.app')
@section('title', 'Panel Admin')

@section('content')
<x-page-header
    title="Panel de administracion"
    subtitle="Vista global de usuarios, retos y actividad."
>
</x-page-header>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-ui.card class="p-5 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Usuarios</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['users'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-5 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Admins</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['admins'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-5 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Retos</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['challenges'] }}</p>
    </x-ui.card>
    <x-ui.card class="p-5 text-center">
        <p class="text-xs font-semibold uppercase text-slate-500">Registros</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['entries'] }}</p>
    </x-ui.card>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-ui.card class="overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <p class="text-sm font-semibold text-slate-900">Usuarios registrados</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-6 py-3 text-left">Nombre</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Rol</th>
                        <th class="px-6 py-3 text-left">Retos</th>
                        <th class="px-6 py-3 text-left">Registro</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-6 py-3">
                                <x-ui.badge :variant="$user->role === 'admin' ? 'danger' : 'info'">
                                    {{ $user->role }}
                                </x-ui.badge>
                            </td>
                            <td class="px-6 py-3 text-slate-600">{{ $user->challenges_count }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $users->links() }}</div>
    </x-ui.card>

    <x-ui.card class="overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <p class="text-sm font-semibold text-slate-900">Retos recientes</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-6 py-3 text-left">Reto</th>
                        <th class="px-6 py-3 text-left">Usuario</th>
                        <th class="px-6 py-3 text-left">Categoria</th>
                        <th class="px-6 py-3 text-left">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($challenges as $challenge)
                        <tr>
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $challenge->title }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $challenge->user->name }}</td>
                            <td class="px-6 py-3 text-slate-600">
                                {{ \App\Models\Challenge::categories()[$challenge->category] }}
                            </td>
                            <td class="px-6 py-3">
                                <x-ui.badge :variant="$challenge->is_completed ? 'success' : 'info'">
                                    {{ $challenge->is_completed ? 'Completado' : 'En progreso' }}
                                </x-ui.badge>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $challenges->links() }}</div>
    </x-ui.card>
</div>
@endsection