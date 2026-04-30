@extends('layouts.app')

@section('title', 'Create Funnel | Sales AI')

@section('content')

{{-- Help banner --}}
<div x-data="{ open: true }" x-show="open" class="mb-6 rounded-2xl border app-border p-4" style="background-color: color-mix(in srgb, var(--app-surface-soft) 70%, transparent)">
    <div class="flex items-start justify-between gap-4">
        <div class="flex gap-3">
            <span class="text-xl">💡</span>
            <div class="text-sm">
                <p class="app-text font-semibold">Cara pakai halaman ini:</p>
                <ol class="app-muted mt-2 space-y-1">
                    <li><strong class="app-text">1.</strong> Isi <strong class="app-text">Nama Produk</strong> & minimal 1 <strong class="app-text">Fitur</strong></li>
                    <li><strong class="app-text">2.</strong> Klik <strong class="text-red-400">⚡ Generate Preview</strong> → AI buat konten otomatis di panel kanan</li>
                    <li><strong class="app-text">3.</strong> Review hasilnya, edit jika perlu, lalu klik <strong class="app-text">Save Funnel</strong></li>
                    <li><strong class="app-text">4.</strong> Setelah disimpan, publish funnel untuk dapat link publik yang bisa dibagikan ke customer</li>
                </ol>
            </div>
        </div>
        <button @click="open = false" class="app-muted shrink-0 text-lg leading-none hover:opacity-80">✕</button>
    </div>
</div>

    <div x-data="{
        /* ── form state ── */
        product_name: '',
        features: [''],
        target_audience: '',
        price: '',
        unique_selling_points: [''],
        headline: '',
        subheadline: '',
        description: '',
        cta_label: 'Start now',
        style_template: 'minimalist',
        status: 'draft',
    
        /* ── preview state ── */
        loading: false,
        preview: null,
        error: null,
    
        /* ── feature helpers ── */
        addFeature() { if (this.features.length < 10) this.features.push('') },
        removeFeature(i) { if (this.features.length > 1) this.features.splice(i, 1) },
        addUsp() { if (this.unique_selling_points.length < 5) this.unique_selling_points.push('') },
        removeUsp(i) { if (this.unique_selling_points.length > 1) this.unique_selling_points.splice(i, 1) },
    
        /* ── generate preview ── */
        async generate() {
            this.loading = true
            this.error = null
            this.preview = null
    
            try {
                const res = await fetch('{{ route('ai.preview') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_name: this.product_name,
                        features: this.features.filter(f => f.trim() !== ''),
                        target_audience: this.target_audience,
                        price: this.price,
                        unique_selling_points: this.unique_selling_points.filter(u => u.trim() !== ''),
                        headline: this.headline,
                        description: this.description,
                    }),
                })
    
                const json = await res.json()
    
                if (!res.ok) {
                    this.error = json.message ?? json.error ?? 'Terjadi kesalahan.'
                } else {
                    this.preview = json.data
                    /* auto-fill form fields from AI result */
                    if (this.preview.headline) this.headline = this.preview.headline
                    if (this.preview.subheadline) this.subheadline = this.preview.subheadline
                    if (this.preview.CTA) this.cta_label = this.preview.CTA
                }
            } catch (e) {
                this.error = 'Gagal menghubungi server. Coba lagi.'
            } finally {
                this.loading = false
            }
        }
    }" class="flex gap-6 items-start">

        {{-- ══════════════════════════════════════════
         LEFT PANEL — Form
    ══════════════════════════════════════════ --}}
        <div class="w-full max-w-xl shrink-0">
            <x-ui.section-heading eyebrow="Create" title="Buat funnel baru"
                description="Isi data produk, klik Generate untuk preview AI, lalu simpan." />

            <x-ui.card class="mt-8 p-6">
                <form method="POST" action="{{ route('funnels.store') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="ai_content_json" :value="preview ? JSON.stringify(preview) : ''" />

                    {{-- Data Produk --}}
                    <div class="app-border border-b pb-5">
                        <h3 class="app-muted mb-4 text-sm font-semibold uppercase tracking-widest">Data Produk</h3>

                        <label class="block space-y-2">
                            <span class="app-text text-sm font-medium">Nama Produk / Layanan</span>
                            <input type="text" name="product_name" x-model="product_name" required
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700" />
                            @error('product_name')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="mt-4 block space-y-2">
                            <span class="app-text text-sm font-medium">Deskripsi Produk</span>
                            <textarea name="description" x-model="description" rows="3" required
                                placeholder="Jelaskan produk/layanan Anda secara singkat"
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"></textarea>
                            @error('description')
                                <span class="text-sm text-red-400">{{ $message }}</span>
                            @enderror
                        </label>

                        {{-- Features --}}
                        <div class="mt-4">
                            <label class="block space-y-2">
                                <span class="app-text text-sm font-medium">Fitur Utama Produk</span>
                                <span class="app-muted ml-2 text-xs">(maks. 10)</span>
                            </label>

                            <div class="mt-2 space-y-2">
                                <template x-for="(feature, index) in features" :key="index">
                                    <div class="flex items-center gap-2">
                                        <input type="text" :name="`features[${index}]`" x-model="features[index]"
                                            placeholder="Contoh: Pengiriman gratis ke seluruh Indonesia"
                                            class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"
                                            required />
                                        <button type="button" @click="removeFeature(index)" x-show="features.length > 1"
                                            class="app-muted shrink-0 rounded-lg p-2 transition hover:text-red-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <button type="button" @click="addFeature" x-show="features.length < 10"
                                class="mt-2 flex items-center gap-1 text-sm text-red-400 transition hover:text-red-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                Tambah fitur
                            </button>
                        </div>

                        {{-- Target Audience --}}
                        <label class="mt-4 block space-y-2">
                            <span class="app-text text-sm font-medium">Target Audiens</span>
                            <input type="text" name="target_audience" x-model="target_audience"
                                placeholder="Contoh: Pengusaha UMKM usia 25-45 tahun"
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700" />
                        </label>

                        {{-- Price --}}
                        <label class="mt-4 block space-y-2">
                            <span class="app-text text-sm font-medium">Harga Produk</span>
                            <input type="text" name="price" x-model="price"
                                placeholder="Contoh: Rp 299.000/bulan"
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700" />
                        </label>

                        {{-- Unique Selling Points --}}
                        <div class="mt-4">
                            <label class="block space-y-2">
                                <span class="app-text text-sm font-medium">Unique Selling Points (USP)</span>
                                <span class="app-muted ml-2 text-xs">Apa yang membedakan produk ini?</span>
                            </label>
                            <div class="mt-2 space-y-2">
                                <template x-for="(usp, index) in unique_selling_points" :key="'usp'+index">
                                    <div class="flex items-center gap-2">
                                        <input type="text" :name="`unique_selling_points[${index}]`" x-model="unique_selling_points[index]"
                                            placeholder="Contoh: Satu-satunya di Indonesia dengan garansi 30 hari"
                                            class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700" />
                                        <button type="button" @click="removeUsp(index)" x-show="unique_selling_points.length > 1"
                                            class="app-muted shrink-0 rounded-lg p-2 transition hover:text-red-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                            <button type="button" @click="addUsp" x-show="unique_selling_points.length < 5"
                                class="mt-2 flex items-center gap-1 text-sm text-red-400 transition hover:text-red-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Tambah USP
                            </button>
                        </div>
                    </div>

                    {{-- Template & Status --}}
                    <div class="grid grid-cols-2 gap-4">
                        <label class="block space-y-2">
                            <span class="app-text text-sm font-medium">Template Gaya</span>
                            <select name="style_template" x-model="style_template"
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700">
                                <option value="minimalist">Minimalist</option>
                                <option value="bold">Bold/Colorful</option>
                                <option value="corporate">Corporate</option>
                            </select>
                        </label>
                        <label class="block space-y-2">
                            <span class="app-text text-sm font-medium">Status</span>
                            <select name="status" x-model="status"
                                class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        {{-- Generate Preview --}}
                        <button type="button" @click="generate"
                            :disabled="loading || !product_name || features.filter(f => f.trim()).length === 0"
                            class="inline-flex items-center gap-2 rounded-xl border border-red-700 bg-red-950/40 px-4 py-2.5 text-sm font-medium text-red-400 transition hover:bg-red-900/50 disabled:cursor-not-allowed disabled:opacity-40">
                            <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                    clip-rule="evenodd" />
                            </svg>
                            <svg x-show="loading" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                            </svg>
                            <span x-text="loading ? 'Generating…' : 'Generate Preview'"></span>
                        </button>

                        <x-ui.button type="submit">Save Funnel</x-ui.button>
                        <a href="{{ route('funnels.index') }}"><x-ui.button variant="ghost"
                                type="button">Cancel</x-ui.button></a>
                    </div>
                </form>
            </x-ui.card>
        </div>

        {{-- ══════════════════════════════════════════
         RIGHT PANEL — Live Preview
    ══════════════════════════════════════════ --}}
        <div class="flex-1 min-w-0 sticky top-8">
            <p class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Live Preview</p>

            {{-- Idle state --}}
            <div x-show="!loading && !preview && !error"
                class="panel-soft app-muted flex h-96 items-center justify-center rounded-2xl border border-dashed text-sm">
                <span class="ml-2">
                    Isi form lalu klik
                </span> <span class="mx-1 font-semibold text-red-400">Generate Preview</span> untuk melihat
                hasil AI.
            </div>

            {{-- Loading skeleton --}}
            <div x-show="loading" class="panel-soft space-y-4 rounded-2xl p-6">
                <div class="app-surface-soft h-8 w-3/4 animate-pulse rounded-lg"></div>
                <div class="app-surface-soft h-4 w-1/2 animate-pulse rounded-lg"></div>
                <div class="mt-4 space-y-2">
                    <div class="app-surface-soft h-3 w-full animate-pulse rounded"></div>
                    <div class="app-surface-soft h-3 w-5/6 animate-pulse rounded"></div>
                    <div class="app-surface-soft h-3 w-4/6 animate-pulse rounded"></div>
                </div>
                <div class="app-surface-soft mt-4 h-10 w-32 animate-pulse rounded-xl"></div>
            </div>

            {{-- Error --}}
            <div x-show="error && !loading"
                class="rounded-2xl border border-red-800/50 bg-red-950/40 p-4 text-sm text-red-300" x-text="error"></div>

            {{-- Preview card --}}
            <div x-show="preview && !loading" class="panel rounded-2xl overflow-hidden text-sm">

                {{-- Navbar --}}
                <div x-show="preview?.navbar" class="app-header flex items-center justify-between px-6 py-3">
                    <span class="app-text font-bold" x-text="preview?.navbar?.brand ?? product_name"></span>
                    <div class="flex gap-3">
                        <template x-for="link in (preview?.navbar?.links ?? [])" :key="link">
                            <span class="app-muted text-xs" x-text="link"></span>
                        </template>
                    </div>
                </div>

                {{-- Hero --}}
                <div class="app-gradient-surface px-8 py-10 text-center">
                    <h1 class="app-text text-2xl font-bold leading-tight" x-text="preview?.headline"></h1>
                    <p class="app-muted mt-3" x-text="preview?.subheadline"></p>
                    <div class="mt-6">
                        <span class="inline-block rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white"
                            x-text="preview?.cta_primary ?? preview?.CTA ?? cta_label"></span>
                    </div>
                </div>

                <div class="app-border divide-y">

                    {{-- Social Proof --}}
                    <div class="px-6 py-5" x-show="preview?.social_proof">
                        <div class="grid grid-cols-3 gap-3 text-center">
                            <template x-for="(stat, key) in (preview?.social_proof ?? {})" :key="key">
                                <div>
                                    <p class="app-text text-lg font-bold" x-text="stat.value"></p>
                                    <p class="app-muted text-xs" x-text="stat.label"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Benefits --}}
                    <div class="px-6 py-5" x-show="preview?.benefits?.length">
                        <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Benefits</h3>
                        <ul class="space-y-2">
                            <template x-for="b in (preview?.benefits ?? [])" :key="b">
                                <li class="app-text flex items-start gap-2 text-sm">
                                    <span class="mt-0.5 shrink-0 text-red-400">✓</span>
                                    <span x-text="b"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Features --}}
                    <div class="px-6 py-5" x-show="preview?.features?.length">
                        <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Features</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <template x-for="f in (preview?.features ?? [])" :key="f?.title ?? f">
                                <div class="panel-soft rounded-xl p-3">
                                    <template x-if="typeof f === 'object'">
                                        <div>
                                            <p class="app-text font-medium" x-text="(f.icon ?? '') + ' ' + (f.title ?? '')"></p>
                                            <p class="app-muted mt-1 text-xs" x-text="f.description ?? ''"></p>
                                        </div>
                                    </template>
                                    <template x-if="typeof f === 'string'">
                                        <p class="app-muted" x-text="'• ' + f"></p>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Price --}}
                    <div class="px-6 py-5 text-center" x-show="preview?.price">
                        <template x-if="typeof preview?.price === 'object'">
                            <div>
                                <template x-if="preview?.price?.badge">
                                    <span class="inline-block rounded-full bg-red-600 px-3 py-1 text-xs font-bold text-white" x-text="preview.price.badge"></span>
                                </template>
                                <p class="app-text mt-2 text-3xl font-bold" x-text="preview.price.amount"></p>
                                <p class="app-muted text-xs" x-text="preview.price.period ?? ''"></p>
                                <template x-if="preview?.price?.original">
                                    <p class="app-muted mt-1 text-xs line-through" x-text="preview.price.original"></p>
                                </template>
                                <ul class="mt-3 space-y-1" x-show="preview?.price?.includes?.length">
                                    <template x-for="item in (preview?.price?.includes ?? [])" :key="item">
                                        <li class="app-muted text-xs" x-text="'✓ ' + item"></li>
                                    </template>
                                </ul>
                            </div>
                        </template>
                        <template x-if="typeof preview?.price === 'string'">
                            <p class="app-text text-2xl font-bold" x-text="preview.price"></p>
                        </template>
                    </div>

                    {{-- Testimonials --}}
                    <div class="px-6 py-5" x-show="preview?.testimonials?.length">
                        <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">Testimonials</h3>
                        <div class="space-y-3">
                            <template x-for="t in (preview?.testimonials ?? [])" :key="t.name">
                                <blockquote class="panel-soft rounded-xl p-3">
                                    <p class="app-text text-xs italic" x-text="'&ldquo;' + t.quote + '&rdquo;'"></p>
                                    <p class="app-muted mt-1 text-xs" x-text="t.name + (t.role ? ' — ' + t.role : '')"></p>
                                </blockquote>
                            </template>
                        </div>
                    </div>

                    {{-- FAQ --}}
                    <div class="px-6 py-5" x-show="preview?.faq?.length">
                        <h3 class="app-muted mb-3 text-xs font-semibold uppercase tracking-widest">FAQ</h3>
                        <div class="space-y-3">
                            <template x-for="item in (preview?.faq ?? [])" :key="item.question">
                                <div class="panel-soft rounded-xl p-3">
                                    <p class="app-text text-xs font-semibold" x-text="item.question"></p>
                                    <p class="app-muted mt-1 text-xs" x-text="item.answer"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- CTA Banner --}}
                    <div class="px-6 py-6 text-center">
                        <span class="inline-block rounded-xl bg-red-600 px-8 py-3 text-sm font-semibold text-white"
                            x-text="preview?.CTA ?? cta_label"></span>
                    </div>

                </div>

                {{-- Footer --}}
                <div x-show="preview?.footer" class="app-header px-6 py-4 text-center">
                    <p class="app-muted text-xs" x-text="preview?.footer?.tagline ?? ''"></p>
                    <p class="app-muted mt-1 text-xs" x-text="preview?.footer?.copyright ?? ''"></p>
                </div>

            </div>
        </div>

    </div>
@endsection
