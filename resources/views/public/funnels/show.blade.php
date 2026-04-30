@extends('layouts.marketing')

@section('title', $funnel->name . ' | Sales AI')
@section('public_mode', '1')

@section('content')
    @php
        $templateClass = match ($funnel->style_template) {
            'bold' => 'border-red-700/60 bg-red-950/20',
            'corporate' => 'border-slate-600/60 bg-slate-950/20',
            default => '',
        };
    @endphp

    <section class="section-shell py-20">
        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-2">
            <x-ui.card class="p-8 {{ $templateClass }}">
                <x-ui.badge>{{ data_get($funnel->pages->first()?->content, 'hero_badge', 'Premium Funnel') }}</x-ui.badge>
                <h1 class="app-text mt-6 text-4xl font-semibold leading-tight">
                    {{ data_get($funnel->pages->first()?->content, 'hero_title', $funnel->headline) }}
                </h1>
                <p class="app-muted mt-4">
                    {{ data_get($funnel->pages->first()?->content, 'hero_subtitle', $funnel->subheadline) }}
                </p>
                <ul class="app-text mt-8 space-y-2">
                    @foreach (data_get($funnel->pages->first()?->content, 'benefits', []) as $benefit)
                        <li>- {{ $benefit }}</li>
                    @endforeach
                </ul>
            </x-ui.card>

            <x-ui.card class="p-8">
                <h2 class="app-text text-2xl font-semibold">Book your strategy call</h2>
                <p class="app-muted mt-2">Isi data berikut dan tim kami akan menghubungi Anda.</p>
                <p class="mt-3 inline-flex rounded-full border border-red-900/40 bg-red-950/25 px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-red-300">
                    Published Page
                </p>

                <form method="POST" action="{{ route('funnels.public.leads.store', $funnel) }}" class="mt-6 space-y-4">
                    @csrf
                    <x-ui.input label="Nama" name="name" :value="old('name')" required />
                    <x-ui.input label="Email" name="email" type="email" :value="old('email')" required />
                    <x-ui.input label="Phone" name="phone" :value="old('phone')" />
                    <label class="block space-y-2">
                        <span class="app-text text-sm font-medium">Catatan</span>
                        <textarea
                            name="notes"
                            rows="3"
                            class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"
                        >{{ old('notes') }}</textarea>
                    </label>
                    <x-ui.button type="submit" class="w-full">{{ $funnel->cta_label }}</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </section>
@endsection
