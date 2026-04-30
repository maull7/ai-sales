@props([
    'soft' => false,
])

<div {{ $attributes->class([$soft ? 'panel-soft' : 'panel']) }}>
    {{ $slot }}
</div>
