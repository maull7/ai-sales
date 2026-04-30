@extends('layouts.app')

@section('title', 'Kampanye Saya | Sales AI')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-ui.section-heading
            eyebrow="Kampanye"
            title="Kampanye Saya"
            description="Publish kampanye untuk mengaktifkan link publik dan mulai capture lead."
        />
        <a href="{{ route('funnels.create') }}">
            <x-ui.button><i class="ti ti-sparkles mr-1.5"></i>Buat Kampanye Baru</x-ui.button>
        </a>
    </div>

    <div class="mt-8 space-y-3">
        @forelse ($funnels as $funnel)
            <x-ui.card class="p-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('funnels.show', $funnel) }}"
                                class="font-semibold hover:text-red-400">{{ $funnel->name }}</a>
                            <x-ui.badge tone="{{ $funnel->status === 'published' ? 'success' : 'muted' }}">
                                {{ $funnel->status === 'published' ? '🌐 Aktif' : '📝 Draft' }}
                            </x-ui.badge>
                        </div>
                        <p class="app-muted mt-1 truncate text-sm">{{ $funnel->headline }}</p>
                        @if($funnel->status === 'published')
                            <p class="mt-1 truncate text-xs text-green-500">
                                <i class="ti ti-link"></i>
                                {{ route('funnels.public.show', $funnel) }}
                            </p>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <span class="app-muted text-sm">
                            <i class="ti ti-users text-xs"></i> {{ $funnel->leads_count }} lead
                        </span>

                        {{-- Publish / Unpublish --}}
                        <form method="POST" action="{{ route('funnels.publish', $funnel) }}">
                            @csrf @method('PATCH')
                            @if($funnel->status === 'draft')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-red-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-600">
                                    <i class="ti ti-world-upload"></i> Publish
                                </button>
                            @else
                                <button type="submit"
                                    class="app-chip inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs transition hover:opacity-80">
                                    <i class="ti ti-eye-off"></i> Jadikan Draft
                                </button>
                            @endif
                        </form>

                        <a href="{{ route('funnels.show', $funnel) }}">
                            <x-ui.button variant="ghost" class="text-xs">Detail</x-ui.button>
                        </a>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="p-10 text-center">
                <i class="ti ti-rocket-off app-muted text-4xl"></i>
                <p class="app-muted mt-3">Belum ada kampanye.</p>
                <a href="{{ route('funnels.create') }}" class="mt-4 inline-block">
                    <x-ui.button><i class="ti ti-sparkles mr-1.5"></i>Buat Kampanye Pertama</x-ui.button>
                </a>
            </x-ui.card>
        @endforelse
    </div>
@endsection
