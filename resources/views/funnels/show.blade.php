@extends('layouts.app')

@section('title', $funnel->name . ' | Sales AI')

@section('content')
    <x-ui.card class="mb-8 p-5">
        <p class="text-sm font-semibold text-red-400">Alur Funnel Berhasil</p>
        <div class="mt-4 grid gap-3 md:grid-cols-4">
            <div class="app-chip rounded-xl px-3 py-2 text-sm">1. Input Produk</div>
            <div class="app-chip rounded-xl px-3 py-2 text-sm">2. Generate Preview</div>
            <div class="app-chip rounded-xl px-3 py-2 text-sm">3. Simpan Funnel</div>
            <div class="app-chip rounded-xl px-3 py-2 text-sm">4. Public Preview</div>
        </div>
    </x-ui.card>

    <div class="grid gap-8 lg:grid-cols-[2fr_1fr]">
        <x-ui.card class="p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <x-ui.badge tone="{{ $funnel->status === 'published' ? 'success' : 'muted' }}">
                        {{ $funnel->status === 'published' ? '🌐 Aktif & Publik' : '📝 Draft' }}
                    </x-ui.badge>
                    <h2 class="mt-3 text-2xl font-semibold">{{ $funnel->name }}</h2>
                    <p class="app-muted mt-1">{{ $funnel->headline }}</p>
                    @if ($funnel->subheadline)
                        <p class="app-muted mt-1 text-sm">{{ $funnel->subheadline }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($funnel->status === 'published')
                        <a href="{{ route('funnels.public.show', $funnel) }}" target="_blank">
                            <x-ui.button variant="secondary">
                                <i class="ti ti-external-link mr-1.5"></i>Buka Halaman Publik
                            </x-ui.button>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('funnels.publish', $funnel) }}">
                        @csrf @method('PATCH')
                        @if($funnel->status === 'draft')
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-600">
                                <i class="ti ti-world-upload"></i> Publish Sekarang
                            </button>
                        @else
                            <button type="submit"
                                class="app-chip inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-medium transition hover:opacity-80">
                                <i class="ti ti-eye-off"></i> Jadikan Draft
                            </button>
                        @endif
                    </form>
                    <a href="{{ route('funnels.edit', $funnel) }}">
                        <x-ui.button variant="ghost"><i class="ti ti-edit mr-1.5"></i>Edit</x-ui.button>
                    </a>
                </div>
            </div>

            {{-- Public link box --}}
            @if($funnel->status === 'published')
            <div class="mt-5 flex items-center gap-3 rounded-xl border border-green-900/40 bg-green-950/20 px-4 py-3">
                <i class="ti ti-link text-green-400"></i>
                <span class="flex-1 truncate text-sm text-green-300">{{ route('funnels.public.show', $funnel) }}</span>
                <button
                    onclick="navigator.clipboard.writeText('{{ route('funnels.public.show', $funnel) }}'); this.textContent='Tersalin!'; setTimeout(()=>this.textContent='Salin',2000)"
                    class="shrink-0 rounded-lg border border-green-800/50 px-3 py-1 text-xs text-green-400 transition hover:bg-green-900/30">
                    Salin
                </button>
            </div>
            @else
            <div class="mt-5 flex items-center gap-3 rounded-xl border app-border px-4 py-3" style="background-color: color-mix(in srgb, var(--app-surface-soft) 60%, transparent)">
                <i class="ti ti-lock app-muted"></i>
                <span class="app-muted text-sm">Publish kampanye untuk mengaktifkan link publik yang bisa dibagikan ke customer.</span>
            </div>
            @endif

            @if ($funnel->description)
                <p class="app-text mt-5">{{ $funnel->description }}</p>
            @endif
        </x-ui.card>

        <x-ui.card class="p-6">
            <h3 class="text-lg font-semibold">Funnel Info</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <dt class="app-muted">Slug</dt>
                    <dd class="font-medium">{{ $funnel->slug }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="app-muted">CTA</dt>
                    <dd class="font-medium">{{ $funnel->cta_label }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="app-muted">Pages</dt>
                    <dd class="font-medium">{{ $funnel->pages->count() }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="app-muted">Leads</dt>
                    <dd class="font-medium">{{ $funnel->leads->count() }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>

    <x-ui.card class="mt-8 p-6">
        @php
            $generated = data_get($funnel->pages->firstWhere('slug', 'landing-page')?->content, 'generated', []);
        @endphp
        @if (is_array($generated) && $generated !== [])
            <div
                class="mb-6 space-y-4"
                x-data="{
                    section: 'headline',
                    instruction: '',
                    loading: false,
                    async regenerate() {
                        this.loading = true;
                        const res = await fetch('{{ route('funnels.regenerate-section', $funnel) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({ section: this.section, instruction: this.instruction }),
                        });
                        if (res.ok) {
                            window.location.reload();
                        }
                        this.loading = false;
                    }
                }"
            >
                <h3 class="text-lg font-semibold">AI Re-generate Section</h3>
                <div class="grid gap-3 md:grid-cols-3">
                    <select x-model="section" class="app-input rounded-xl px-4 py-3 text-sm outline-none">
                        <option value="headline">Headline</option>
                        <option value="subheadline">Subheadline</option>
                        <option value="benefits">Benefits</option>
                        <option value="features">Features</option>
                        <option value="price">Price</option>
                        <option value="CTA">CTA</option>
                        <option value="testimonial">Testimonial</option>
                    </select>
                    <input x-model="instruction" class="app-input rounded-xl px-4 py-3 text-sm outline-none md:col-span-2" placeholder="Instruksi opsional: lebih bombastis, lebih profesional, dll" />
                </div>
                <button @click="regenerate()" :disabled="loading" class="inline-flex rounded-xl bg-red-700 px-4 py-2 text-sm font-semibold text-white">
                    <span x-show="!loading">Regenerate</span>
                    <span x-show="loading">Processing...</span>
                </button>
            </div>

            <div class="mb-8 grid gap-4 md:grid-cols-2">
                <x-ui.card soft class="p-4">
                    <p class="app-muted text-xs uppercase tracking-[0.2em]">AI Headline</p>
                    <p class="mt-2 text-base font-semibold">{{ $generated['headline'] ?? '-' }}</p>
                </x-ui.card>
                <x-ui.card soft class="p-4">
                    <p class="app-muted text-xs uppercase tracking-[0.2em]">AI CTA</p>
                    <p class="mt-2 text-base font-semibold">{{ $generated['CTA'] ?? '-' }}</p>
                </x-ui.card>
            </div>
        @endif

        <h3 class="text-xl font-semibold">Captured Leads</h3>
        <div class="mt-4 overflow-x-auto">
            <table class="app-border min-w-full divide-y text-sm">
                <thead>
                    <tr class="app-muted text-left">
                        <th class="py-3 pr-4">Name</th>
                        <th class="py-3 pr-4">Email</th>
                        <th class="py-3 pr-4">Phone</th>
                        <th class="py-3 pr-4">Source</th>
                        <th class="py-3">Created</th>
                    </tr>
                </thead>
                <tbody class="app-border divide-y">
                    @forelse ($funnel->leads as $lead)
                        <tr>
                            <td class="py-3 pr-4 font-medium">{{ $lead->name }}</td>
                            <td class="app-text py-3 pr-4">{{ $lead->email }}</td>
                            <td class="app-text py-3 pr-4">{{ $lead->phone ?: '-' }}</td>
                            <td class="py-3 pr-4"><x-ui.badge tone="muted">{{ $lead->source }}</x-ui.badge></td>
                            <td class="app-muted py-3">{{ $lead->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="app-muted py-6 text-center">Belum ada lead masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
@endsection
