@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200/70 bg-white/90 shadow-sm ' . $class]) }}>
    {{ $slot }}
</div>
