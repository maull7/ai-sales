@extends('layouts.app')

@section('title', 'Sales Pages | Sales AI')

@section('content')
    <div class="flex items-center justify-between">
        <x-ui.section-heading
            eyebrow="Sales Pages"
            title="Generated Sales Pages"
            description="Semua halaman sales yang telah di-generate oleh AI."
        />
        <a href="{{ route('funnels.create') }}"><x-ui.button>Generate New</x-ui.button></a>
    </div>

    <div class="mt-8 space-y-4">
        @forelse ($salesPages as $page)
            <x-ui.card class="p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="app-text truncate font-semibold">
                            {{ data_get($page->content_json, 'headline', 'Untitled') }}
                        </p>
                        <p class="app-muted mt-1 truncate text-sm">
                            {{ data_get($page->content_json, 'subheadline', '') }}
                        </p>
                        <p class="app-muted mt-2 text-xs">{{ $page->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('sales-pages.show', $page) }}">
                            <x-ui.button variant="secondary">View</x-ui.button>
                        </a>
                        <a href="{{ route('sales-pages.export', $page) }}">
                            <x-ui.button variant="ghost">Export HTML</x-ui.button>
                        </a>
                        <form method="POST" action="{{ route('sales-pages.destroy', $page) }}"
                            onsubmit="return confirm('Hapus sales page ini?')">
                            @csrf @method('DELETE')
                            <x-ui.button variant="ghost" type="submit"
                                class="text-red-400 hover:text-red-300">Delete</x-ui.button>
                        </form>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="p-8 text-center">
                <p class="app-muted">Belum ada sales page. Buat funnel baru untuk generate.</p>
                <div class="mt-4">
                    <a href="{{ route('funnels.create') }}"><x-ui.button>Generate Sales Page</x-ui.button></a>
                </div>
            </x-ui.card>
        @endforelse
    </div>

    <div class="mt-6">{{ $salesPages->links() }}</div>
@endsection
