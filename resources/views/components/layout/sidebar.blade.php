@php
    $is = fn(string $pattern) => request()->routeIs($pattern);
    $link = function(string $href, string $icon, string $label, bool $active) {
        $base = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all';
        $style = $active
            ? 'bg-red-600 text-white border border-red-600'
            : 'app-muted hover:bg-red-700/10 border border-transparent';
        return "<a href=\"{$href}\" class=\"{$base} {$style}\">
            <i class=\"ti {$icon} text-base\"></i>
            <span>{$label}</span>
        </a>";
    };
@endphp

<aside class="app-header hidden w-60 shrink-0 border-r lg:flex lg:flex-col">
    <div class="flex flex-1 flex-col p-4">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-1 py-2">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-red-900 text-sm font-bold text-white">SA</span>
            <div>
                <p class="app-text text-sm font-semibold">Sales AI</p>
                <p class="app-muted text-xs">Workspace</p>
            </div>
        </a>

        {{-- Nav --}}
        <nav class="mt-6 space-y-1">
            <p class="app-muted mb-2 px-3 text-xs font-semibold uppercase tracking-widest">Menu</p>

            {!! $link(route('dashboard'),       'ti-layout-dashboard', 'Beranda',            $is('dashboard')) !!}
            {!! $link(route('funnels.create'),  'ti-sparkles',         'Buat Halaman Baru',  $is('funnels.create')) !!}
            {!! $link(route('funnels.index'),   'ti-rocket',           'Kampanye Saya',      $is('funnels.index') || $is('funnels.show') || $is('funnels.edit')) !!}
            {!! $link(route('sales-pages.index'), 'ti-file-text',      'Hasil Generate AI',  $is('sales-pages.*')) !!}
        </nav>

        {{-- Step guide --}}
        <div class="panel-soft mt-6 rounded-xl p-4">
            <p class="app-muted flex items-center gap-2 text-xs font-semibold uppercase tracking-widest">
                <i class="ti ti-help-circle"></i> Cara Pakai
            </p>
            <ol class="mt-3 space-y-3">
                @foreach([
                    ['ti-sparkles',    'Buat Halaman Baru',       'Isi produk & klik Generate'],
                    ['ti-robot',       'AI Buat Konten',          'Headline, benefit, CTA otomatis'],
                    ['ti-device-floppy','Simpan & Publish',       'Aktifkan link publik'],
                    ['ti-share',       'Bagikan ke Customer',     'Capture lead dari link'],
                    ['ti-download',    'Export / Regenerate',     'Download HTML atau ubah bagian'],
                ] as $i => [$icon, $title, $desc])
                <li class="flex gap-2.5">
                    <span class="app-chip mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-xs font-bold">{{ $i + 1 }}</span>
                    <div>
                        <p class="app-text flex items-center gap-1.5 text-xs font-medium">
                            <i class="ti {{ $icon }} text-red-400"></i> {{ $title }}
                        </p>
                        <p class="app-muted text-xs">{{ $desc }}</p>
                    </div>
                </li>
                @endforeach
            </ol>
        </div>

        {{-- User --}}
        <div class="mt-auto pt-4">
            <div class="panel-soft flex items-center gap-3 rounded-xl px-3 py-2.5">
                <span class="app-chip flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()?->name ?? auth()->user()?->email ?? 'U', 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="app-text truncate text-xs font-medium">{{ auth()->user()?->name ?? 'User' }}</p>
                    <p class="app-muted truncate text-xs">{{ auth()->user()?->email }}</p>
                </div>
            </div>
        </div>

    </div>
</aside>
