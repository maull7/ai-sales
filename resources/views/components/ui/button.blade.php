@props([
    'variant' => 'primary',
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-red-700 text-white hover:bg-red-600 shadow-glow',
        'secondary' => 'app-surface app-text hover:opacity-85 border app-border',
        'ghost' => 'bg-transparent app-text hover:bg-red-700/15 border app-border',
    ];
@endphp

<button type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold transition duration-200',
        $variants[$variant] ?? $variants['primary'],
    ]) }}>
    {{ $slot }}
</button>
