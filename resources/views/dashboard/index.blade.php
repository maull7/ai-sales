@extends('layouts.app')

@section('title', 'Dashboard | Sales AI')

@section('content')

    {{-- Onboarding banner — tampil hanya kalau belum punya funnel --}}
    @if($metrics['funnelCount'] === 0)
    <div class="mb-8 rounded-2xl border border-red-900/40 bg-red-950/20 p-6">
        <div class="flex flex-wrap items-start gap-4">
            <i class="ti ti-hand-stop text-3xl text-red-400"></i>
            <div class="flex-1">
                <h2 class="app-text text-lg font-semibold">Selamat datang di Sales AI!</h2>
                <p class="app-muted mt-1 text-sm">Belum ada kampanye. Ikuti 3 langkah ini untuk mulai:</p>
                <ol class="mt-4 space-y-2">
                    <li class="flex items-center gap-3 text-sm">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-700 text-xs font-bold text-white">1</span>
                        <span class="app-text">Klik <strong class="app-text">Buat Halaman Baru</strong> di sidebar atau tombol di bawah</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <span class="app-chip flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-xs font-bold">2</span>
                        <span class="app-muted">Isi nama produk & fitur → klik <strong class="app-text">Generate Preview</strong> → AI buat konten</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <span class="app-chip flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-xs font-bold">3</span>
                        <span class="app-muted">Simpan → publish → bagikan link ke customer untuk capture lead</span>
                    </li>
                </ol>
                <div class="mt-5">
                    <a href="{{ route('funnels.create') }}">
                        <x-ui.button><i class="ti ti-sparkles mr-2"></i>Mulai Generate Sekarang</x-ui.button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Kampanye',   'value' => $metrics['funnelCount'],       'icon' => 'ti-rocket',        'hint' => 'Semua kampanye yang pernah dibuat'],
            ['label' => 'Aktif & Publik',   'value' => $metrics['publishedCount'],    'icon' => 'ti-world',         'hint' => 'Kampanye yang bisa diakses customer'],
            ['label' => 'Lead Masuk',       'value' => $metrics['leadCount'],         'icon' => 'ti-users',         'hint' => 'Total calon customer yang submit form'],
            ['label' => 'Publish Ratio',    'value' => $metrics['conversionRate'].'%','icon' => 'ti-chart-bar',     'hint' => 'Persentase kampanye yang sudah aktif'],
        ] as $stat)
        <x-ui.card class="p-5">
            <div class="flex items-start justify-between">
                <p class="app-muted text-sm">{{ $stat['label'] }}</p>
                <i class="ti {{ $stat['icon'] }} app-muted text-xl"></i>
            </div>
            <p class="mt-2 text-3xl font-semibold">{{ $stat['value'] }}</p>
            <p class="app-muted mt-1 text-xs">{{ $stat['hint'] }}</p>
        </x-ui.card>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_280px]">

        {{-- Recent Funnels --}}
        <x-ui.card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Kampanye Terbaru</h2>
                    <p class="app-muted text-xs">Klik kampanye untuk lihat detail & lead masuk</p>
                </div>
                <a href="{{ route('funnels.create') }}">
                    <x-ui.button><i class="ti ti-sparkles mr-1.5"></i>Buat Baru</x-ui.button>
                </a>
            </div>
            <div class="mt-5 space-y-3">
                @forelse ($recentFunnels as $funnel)
                    <a href="{{ route('funnels.show', $funnel) }}"
                        class="panel-soft flex items-center justify-between rounded-xl p-4 transition hover:border-red-900/60">
                        <div class="min-w-0">
                            <p class="truncate font-medium">{{ $funnel->name }}</p>
                            <p class="app-muted truncate text-sm">{{ $funnel->headline }}</p>
                        </div>
                        <div class="ml-4 shrink-0 text-right">
                            <x-ui.badge tone="{{ $funnel->status === 'published' ? 'success' : 'muted' }}">
                                {{ $funnel->status === 'published' ? 'Aktif' : 'Draft' }}
                            </x-ui.badge>
                            <p class="app-muted mt-1 text-xs">{{ $funnel->leads_count }} leads</p>
                        </div>
                    </a>
                @empty
                    <div class="app-border rounded-xl border border-dashed p-6 text-center">
                        <p class="app-muted text-sm">Belum ada funnel.</p>
                        <a href="{{ route('funnels.create') }}" class="mt-3 inline-block text-sm text-red-400 hover:text-red-300">
                            Buat funnel pertama →
                        </a>
                    </div>
                @endforelse
            </div>
            @if(count($recentFunnels) > 0)
            <div class="mt-4 text-right">
                <a href="{{ route('funnels.index') }}" class="app-muted text-sm hover:opacity-80">Lihat semua funnel →</a>
            </div>
            @endif
        </x-ui.card>

        {{-- Quick Actions + Help --}}
        <div class="space-y-4">
            <x-ui.card class="p-5">
                <h3 class="font-semibold">Aksi Cepat</h3>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('funnels.create') }}" class="panel-soft flex items-center gap-3 rounded-xl p-3 text-sm transition hover:border-red-900/50">
                        <i class="ti ti-sparkles text-xl text-red-400"></i>
                        <div>
                            <p class="app-text font-medium">Buat Halaman Baru</p>
                            <p class="app-muted text-xs">Generate konten AI dari data produk</p>
                        </div>
                    </a>
                    <a href="{{ route('funnels.index') }}" class="panel-soft flex items-center gap-3 rounded-xl p-3 text-sm transition hover:opacity-90">
                        <i class="ti ti-rocket app-muted text-xl"></i>
                        <div>
                            <p class="app-text font-medium">Kampanye Saya</p>
                            <p class="app-muted text-xs">Lihat, edit, dan publish kampanye</p>
                        </div>
                    </a>
                    <a href="{{ route('sales-pages.index') }}" class="panel-soft flex items-center gap-3 rounded-xl p-3 text-sm transition hover:opacity-90">
                        <i class="ti ti-file-text app-muted text-xl"></i>
                        <div>
                            <p class="app-text font-medium">Hasil Generate AI</p>
                            <p class="app-muted text-xs">Export HTML, regenerate bagian</p>
                        </div>
                    </a>
                </div>
            </x-ui.card>

            {{-- Glossary --}}
            <x-ui.card class="p-5">
                <h3 class="app-muted text-sm font-semibold">Apa bedanya?</h3>
                <div class="mt-3 space-y-3 text-xs">
                    <div class="panel-soft rounded-lg p-3">
                        <p class="app-text flex items-center gap-2 font-semibold">
                            <i class="ti ti-rocket text-red-400"></i> Kampanye
                        </p>
                        <p class="app-muted mt-1">Halaman dengan URL publik yang bisa dibagikan ke customer untuk capture lead.</p>
                    </div>
                    <div class="panel-soft rounded-lg p-3">
                        <p class="app-text flex items-center gap-2 font-semibold">
                            <i class="ti ti-file-text text-red-400"></i> Hasil Generate AI
                        </p>
                        <p class="app-muted mt-1">Konten yang dibuat AI (headline, benefits, dll). Bisa di-export jadi file HTML.</p>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>
@endsection
