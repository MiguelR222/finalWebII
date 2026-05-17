@props(['variant' => 'slate'])

@php
    $styles = [
        'slate' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-emerald-100 text-emerald-700',
        'warning' => 'bg-amber-100 text-amber-700',
        'danger' => 'bg-rose-100 text-rose-700',
        'info' => 'bg-sky-100 text-sky-700',
    ];

    $classes = $styles[$variant] ?? $styles['slate'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ' . $classes]) }}>
    {{ $slot }}
</span>
