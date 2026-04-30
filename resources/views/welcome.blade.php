@extends('layouts.marketing')

@section('title', 'Sales AI | Premium Funnel Builder')

@section('content')
    <section class="section-shell py-20 sm:py-24">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div>
                <x-ui.badge>Conversion-focused SaaS</x-ui.badge>
                <h1 class="mt-6 text-4xl font-semibold leading-tight sm:text-6xl">
                    Build <span class="text-gradient">premium funnels</span> that convert faster.
                </h1>
                <p class="app-muted mt-6 max-w-xl text-lg leading-8">
                    Sales AI membantu tim Anda membangun funnel modern, menangkap lead berkualitas, dan memantau metrik
                    konversi dalam satu dashboard.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"><x-ui.button>Go to Dashboard</x-ui.button></a>
                    @else
                        <a href="{{ route('register') }}"><x-ui.button>Start Free</x-ui.button></a>
                        <a href="{{ route('login') }}"><x-ui.button variant="ghost">See Demo</x-ui.button></a>
                    @endauth
                </div>
            </div>
            <x-ui.card class="p-6 sm:p-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($stats as $stat)
                        <x-ui.card soft class="p-4">
                            <p class="app-muted text-sm">{{ $stat['label'] }}</p>
                            <p class="app-text mt-2 text-2xl font-semibold">{{ $stat['value'] }}</p>
                        </x-ui.card>
                    @endforeach
                </div>
                <div class="mt-6 rounded-2xl border border-red-900/40 bg-red-950/25 p-5">
                    <p class="text-sm uppercase tracking-[0.2em] text-red-400">Live insight</p>
                    <p class="app-text mt-3 text-lg">Top teams close deals 32% faster with structured funnel automation.</p>
                </div>
            </x-ui.card>
        </div>
    </section>

    <section id="features" class="section-shell py-12">
        <x-ui.section-heading eyebrow="Feature stack" title="Dirancang untuk eksekusi funnel berkecepatan tinggi"
            description="Setiap modul fokus pada satu tujuan: menaikkan conversion rate tanpa menambah kompleksitas teknis." />

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <x-ui.card class="p-6">
                <x-ui.badge tone="muted">Funnel Builder</x-ui.badge>
                <h3 class="mt-4 text-xl font-semibold">Launch funnel dalam hitungan menit</h3>
                <p class="app-muted mt-3 text-sm leading-6">Template premium, struktur modular, dan CTA yang siap dipakai
                    untuk sales campaign Anda.</p>
            </x-ui.card>
            <x-ui.card class="p-6">
                <x-ui.badge tone="muted">Lead Capture</x-ui.badge>
                <h3 class="mt-4 text-xl font-semibold">Kumpulkan lead berkualitas</h3>
                <p class="app-muted mt-3 text-sm leading-6">Form lead sederhana dengan metadata source untuk membantu tim
                    sales melakukan follow-up lebih tepat.</p>
            </x-ui.card>
            <x-ui.card class="p-6">
                <x-ui.badge tone="muted">Analytics</x-ui.badge>
                <h3 class="mt-4 text-xl font-semibold">Pantau performa konversi</h3>
                <p class="app-muted mt-3 text-sm leading-6">Dashboard ringkas untuk melihat jumlah funnel, lead, dan progres
                    campaign secara real-time.</p>
            </x-ui.card>
        </div>
    </section>

    <section id="pricing" class="section-shell py-16">
        <x-ui.card class="p-8 sm:p-10">
            <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <x-ui.section-heading eyebrow="Simple pricing" title="Mulai gratis, scale saat bisnis berkembang"
                        description="Versi MVP ini belum mengaktifkan billing, tetapi flow pricing sudah disiapkan untuk integrasi subscription berikutnya." />
                </div>
                <div class="panel-soft p-6">
                    <p class="text-sm uppercase tracking-[0.2em] text-red-400">Starter</p>
                    <p class="app-text mt-3 text-4xl font-semibold">$0</p>
                    <p class="app-muted mt-2">Akses funnel builder, lead capture, dan dashboard analytics dasar.</p>
                    <ul class="app-muted mt-4 space-y-2 text-sm">
                        <li>- 3 active funnels</li>
                        <li>- Unlimited leads</li>
                        <li>- Conversion dashboard</li>
                    </ul>
                    <div class="mt-6">
                        <a href="{{ route('register') }}"><x-ui.button class="w-full">Activate Workspace</x-ui.button></a>
                    </div>
                </div>
            </div>
        </x-ui.card>
    </section>
@endsection
