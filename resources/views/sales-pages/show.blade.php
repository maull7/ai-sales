@extends('layouts.app')

@section('title', 'Sales Page | Sales AI')

@section('content')
@php $c = $salesPage->content_json; @endphp

<div
    x-data="{
        content: {{ json_encode($salesPage->content_json) }},
        section: 'headline',
        instruction: '',
        loading: false,
        error: null,
        async regenerate() {
            this.loading = true; this.error = null;
            const res = await fetch('{{ route('sales-pages.regenerate', $salesPage) }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ section: this.section, instruction: this.instruction }),
            });
            const json = await res.json();
            if (res.ok) { this.content = json.data; } else { this.error = json.error ?? 'Error'; }
            this.loading = false;
        }
    }"
>
    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="app-muted text-xs uppercase tracking-widest">Sales Page #{{ $salesPage->id }}</p>
            <h1 class="mt-1 text-2xl font-semibold" x-text="content.headline ?? '—'"></h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('sales-pages.export', $salesPage) }}"><x-ui.button variant="secondary">Export HTML</x-ui.button></a>
            <a href="{{ route('sales-pages.index') }}"><x-ui.button variant="ghost">← Back</x-ui.button></a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">

        {{-- Preview --}}
        <div class="space-y-4">

            {{-- Hero --}}
            <x-ui.card class="overflow-hidden p-0">
                <div class="app-gradient-surface px-8 py-10 text-center">
                    <h2 class="app-text text-2xl font-bold" x-text="content.headline"></h2>
                    <p class="app-muted mt-3" x-text="content.subheadline"></p>
                    <div class="mt-6">
                        <span class="inline-block rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white" x-text="content.CTA"></span>
                    </div>
                </div>
            </x-ui.card>

            {{-- Benefits --}}
            <x-ui.card class="p-6" x-show="content.benefits?.length">
                <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Benefits</h3>
                <ul class="space-y-2">
                    <template x-for="b in (content.benefits ?? [])" :key="b">
                        <li class="app-text flex items-start gap-2 text-sm">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span x-text="b"></span>
                        </li>
                    </template>
                </ul>
            </x-ui.card>

            {{-- Features --}}
            <x-ui.card class="p-6" x-show="content.features?.length">
                <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Features</h3>
                <ul class="grid gap-2 sm:grid-cols-2">
                    <template x-for="f in (content.features ?? [])" :key="f">
                        <li class="app-chip rounded-lg border px-3 py-2 text-sm" x-text="f"></li>
                    </template>
                </ul>
            </x-ui.card>

            {{-- Price + Testimonial --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.card class="p-6" x-show="content.price">
                    <p class="app-muted text-xs uppercase tracking-widest">Price</p>
                    <p class="app-text mt-2 text-3xl font-bold" x-text="content.price"></p>
                </x-ui.card>
                <x-ui.card class="p-6" x-show="content.testimonial">
                    <p class="app-muted text-xs uppercase tracking-widest">Testimonial</p>
                    <template x-if="typeof content.testimonial === 'object'">
                        <div class="mt-2">
                            <p class="app-text text-sm italic" x-text="'&ldquo;' + (content.testimonial?.quote ?? content.testimonial?.text ?? '') + '&rdquo;'"></p>
                            <p class="app-muted mt-1 text-xs" x-text="(content.testimonial?.name ?? '') + (content.testimonial?.role ? ' — ' + content.testimonial.role : '')"></p>
                        </div>
                    </template>
                    <template x-if="typeof content.testimonial === 'string'">
                        <p class="app-text mt-2 text-sm italic" x-text="'&ldquo;' + content.testimonial + '&rdquo;'"></p>
                    </template>
                </x-ui.card>
            </div>
        </div>

        {{-- Regenerate Panel --}}
        <div class="space-y-4">
            <x-ui.card class="p-5">
                <h3 class="font-semibold">Regenerate Section</h3>
                <p class="app-muted mt-1 text-xs">Tulis ulang satu bagian tanpa mengubah yang lain.</p>

                <div class="mt-4 space-y-3">
                    <select x-model="section" class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none focus:border-red-700">
                        @foreach(['headline','subheadline','benefits','features','price','CTA','testimonial'] as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>

                    <input x-model="instruction" type="text"
                        placeholder="Instruksi opsional (lebih persuasif, dll)"
                        class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none focus:border-red-700" />

                    <button @click="regenerate" :disabled="loading"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-600 disabled:opacity-50">
                        <svg x-show="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                        </svg>
                        <span x-text="loading ? 'Generating…' : 'Regenerate'"></span>
                    </button>

                    <p x-show="error" x-text="error" class="text-sm text-red-400"></p>
                </div>
            </x-ui.card>

            {{-- Input data used --}}
            <x-ui.card class="p-5">
                <h3 class="app-muted mb-3 text-sm font-semibold">Input Data</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="app-muted text-xs">Product</dt>
                        <dd class="app-text">{{ data_get($salesPage->input_data, 'product_name', '—') }}</dd>
                    </div>
                    @if($features = data_get($salesPage->input_data, 'features'))
                    <div>
                        <dt class="app-muted text-xs">Features</dt>
                        <dd class="app-text">{{ implode(', ', $features) }}</dd>
                    </div>
                    @endif
                </dl>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
