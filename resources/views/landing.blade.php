<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ChallengeTracker') }} — Retos diarios que se mantienen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 top-20 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute -right-20 bottom-0 h-[28rem] w-[28rem] rounded-full bg-sky-500/15 blur-3xl"></div>
        <div class="absolute left-1/2 top-1/3 h-64 w-64 -translate-x-1/2 rounded-full bg-violet-500/10 blur-3xl"></div>
    </div>

    <header class="relative z-20 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-sky-500 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/25">CT</span>
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-white">ChallengeTracker</p>
                    <p class="text-xs text-slate-400">Habitos con claridad</p>
                </div>
            </a>
            <div class="hidden items-center gap-3 sm:flex">
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Iniciar sesion</a>
                <a href="{{ route('register') }}" class="inline-flex items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-100">Crear cuenta</a>
            </div>
            <div class="flex items-center gap-2 sm:hidden">
                <a href="{{ route('login') }}" class="rounded-full border border-white/15 px-3 py-1.5 text-xs font-semibold text-white">Entrar</a>
                <a href="{{ route('register') }}" class="rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-slate-900">Registro</a>
            </div>
        </nav>
    </header>

    <main class="relative z-10">
        <section class="mx-auto max-w-6xl px-4 pb-20 pt-16 sm:px-6 lg:flex lg:items-center lg:gap-16 lg:px-8 lg:pt-24">
            <div class="max-w-xl lg:flex-1">
                <p class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-200">
                    Productividad sin friccion
                </p>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Construye rachas reales sobre tus retos.
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-slate-300">
                    Define metas por dias, registra tu avance diario y visualiza el progreso en un panel limpio.
                    Pensado para equipos y estudiantes que necesitan constancia, no solo listas de tareas.
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-emerald-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                        Empezar gratis
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        Ya tengo cuenta
                    </a>
                </div>
                <p class="mt-6 text-xs text-slate-500">Sin tarjeta para probar · Panel responsive · Listo para clase o demo</p>
            </div>
            <div class="mt-14 lg:mt-0 lg:flex-1">
                <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/90 to-slate-800/80 p-6 shadow-2xl shadow-black/40 sm:p-8">
                    <div class="absolute right-6 top-6 h-16 w-16 rounded-full bg-emerald-400/20 blur-2xl"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Vista previa</p>
                    <p class="mt-2 text-lg font-semibold text-white">Tu racha semanal</p>
                    <div class="mt-6 space-y-4">
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Reto activo</span>
                            <span class="text-sm font-semibold text-emerald-300">30 dias · Fitness</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Progreso hoy</span>
                            <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-200">Completado</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-emerald-400 to-sky-400"></div>
                        </div>
                        <p class="text-xs text-slate-500">Historial, edicion de registros y panel admin incluidos.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-t border-white/10 bg-slate-900/40 py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Todo lo que necesitas para seguir el ritmo</h2>
                    <p class="mt-4 text-slate-400">Flujo completo: cuenta, retos, progreso diario y administracion.</p>
                </div>
                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 transition hover:border-emerald-400/40 hover:bg-white/[0.07]">
                        <div class="text-2xl font-bold text-emerald-300">01</div>
                        <h3 class="mt-3 text-lg font-semibold text-white">Retos personalizados</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Categoria, dificultad, dias objetivo y fechas claras desde el primer dia.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 transition hover:border-sky-400/40 hover:bg-white/[0.07]">
                        <div class="text-2xl font-bold text-sky-300">02</div>
                        <h3 class="mt-3 text-lg font-semibold text-white">Registro diario</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Una entrada por dia por reto, notas opcionales y edicion cuando necesites ajustar.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 transition hover:border-violet-400/40 hover:bg-white/[0.07] sm:col-span-2 lg:col-span-1">
                        <div class="text-2xl font-bold text-violet-300">03</div>
                        <h3 class="mt-3 text-lg font-semibold text-white">Panel y admin</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">Dashboard con resumen de retos y vista administrativa para supervisar la plataforma.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20">
            <div class="mx-auto max-w-4xl rounded-3xl border border-emerald-400/30 bg-gradient-to-r from-emerald-500/20 via-slate-900/80 to-sky-500/20 px-6 py-12 text-center sm:px-12">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Listo para tu siguiente reto?</h2>
                <p class="mt-3 text-slate-300">Crea tu cuenta en segundos y lleva el seguimiento a donde vayas.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex rounded-full bg-white px-8 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-slate-100">Crear cuenta</a>
                    <a href="{{ route('login') }}" class="inline-flex rounded-full border border-white/30 px-8 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Iniciar sesion</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative z-10 border-t border-white/10 bg-slate-950/80 py-10 text-center text-sm text-slate-500">
        <p class="font-medium text-slate-400">{{ config('app.name', 'ChallengeTracker') }}</p>
        <p class="mt-1">Programacion para Internet II</p>
        <p class="mt-4 text-xs text-slate-600">&copy; {{ date('Y') }} ChallengeTracker. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
