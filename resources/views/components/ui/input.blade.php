@props([
    'label' => null,
    'name',
    'type' => 'text',
])

<label class="block space-y-2">
    @if ($label)
        <span class="app-text text-sm font-medium">{{ $label }}</span>
    @endif

    <input
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'app-input w-full rounded-xl px-4 py-3 text-sm outline-none ring-0 transition focus:border-red-700',
        ]) }}
    />

    @error($name)
        <span class="text-sm text-red-400">{{ $message }}</span>
    @enderror
</label>
