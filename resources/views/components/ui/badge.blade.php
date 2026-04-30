@props([
    'tone' => 'default',
])

@php
    $tones = [
        'default' => 'border-red-900/50 bg-red-950/50 text-red-100',
        'muted' => 'app-border app-surface-soft app-muted',
        'success' => 'border-emerald-900/50 bg-emerald-950/40 text-emerald-100',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium uppercase tracking-[0.2em]',
    $tones[$tone] ?? $tones['default'],
]) }}>
    {{ $slot }}
</span>
