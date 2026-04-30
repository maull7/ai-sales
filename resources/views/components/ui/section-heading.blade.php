@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
])

<div {{ $attributes->class([$align === 'center' ? 'text-center' : 'text-left']) }}>
    @if ($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-red-400">{{ $eyebrow }}</p>
    @endif

    <h2 class="app-text mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $title }}</h2>

    @if ($description)
        <p class="app-muted mt-4 max-w-2xl text-base leading-7 {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $description }}
        </p>
    @endif
</div>
