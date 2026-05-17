@if(session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200/80 bg-emerald-50/80 p-4 text-emerald-900 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-sm font-semibold text-white">OK</span>
            <div>
                <p class="text-sm font-semibold">Accion completada</p>
                <p class="text-sm text-emerald-800">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

@if(session('info'))
    <div class="mb-6 rounded-2xl border border-sky-200/80 bg-sky-50/80 p-4 text-sky-900 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-sky-600 text-sm font-semibold text-white">i</span>
            <div>
                <p class="text-sm font-semibold">Dato importante</p>
                <p class="text-sm text-sky-800">{{ session('info') }}</p>
            </div>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 rounded-2xl border border-rose-200/80 bg-rose-50/80 p-4 text-rose-900 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-rose-600 text-sm font-semibold text-white">!</span>
            <div>
                <p class="text-sm font-semibold">Ocurrio un problema</p>
                <p class="text-sm text-rose-800">{{ session('error') }}</p>
            </div>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-2xl border border-rose-200/80 bg-rose-50/80 p-4 text-rose-900 shadow-sm">
        <p class="text-sm font-semibold">Por favor corrige los siguientes errores:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-rose-800">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif