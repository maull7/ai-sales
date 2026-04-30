@extends('layouts.app')

@section('title', 'Edit Funnel | Sales AI')

@section('content')
    <div class="max-w-3xl">
        <x-ui.section-heading
            eyebrow="Update"
            title="Edit Funnel"
            description="Perbarui data produk lalu simpan. AI akan generate ulang konten otomatis."
        />

        <x-ui.card class="mt-8 p-6">
            <form method="POST" action="{{ route('funnels.update', $funnel) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Produk / Layanan" name="product_name" :value="old('product_name', $funnel->product_name)" required />

                <label class="block space-y-2">
                    <span class="app-text text-sm font-medium">Deskripsi Produk</span>
                    <textarea name="description" rows="3" required
                        class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"
                    >{{ old('description', $funnel->description) }}</textarea>
                </label>

                <div class="space-y-2">
                    <span class="app-text text-sm font-medium">Fitur Utama Produk</span>
                    @foreach (old('features', $funnel->features ?? ['']) as $index => $feature)
                        <input type="text" name="features[]" value="{{ $feature }}" required
                            class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"
                            placeholder="Fitur {{ $index + 1 }}" />
                    @endforeach
                </div>

                <x-ui.input label="Target Audiens" name="target_audience" :value="old('target_audience', $funnel->target_audience)" required
                    placeholder="Contoh: Pengusaha UMKM usia 25-45 tahun" />

                <x-ui.input label="Harga Produk" name="price" :value="old('price', $funnel->price)" required
                    placeholder="Contoh: Rp 299.000/bulan" />

                <div class="space-y-2">
                    <span class="app-text text-sm font-medium">Unique Selling Points (USP)</span>
                    @foreach (old('unique_selling_points', $funnel->unique_selling_points ?? ['']) as $index => $usp)
                        <input type="text" name="unique_selling_points[]" value="{{ $usp }}"
                            class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700"
                            placeholder="USP {{ $index + 1 }}" />
                    @endforeach
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block space-y-2">
                        <span class="app-text text-sm font-medium">Template Gaya</span>
                        <select name="style_template" class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700">
                            <option value="minimalist" @selected(old('style_template', $funnel->style_template) === 'minimalist')>Minimalist</option>
                            <option value="bold" @selected(old('style_template', $funnel->style_template) === 'bold')>Bold/Colorful</option>
                            <option value="corporate" @selected(old('style_template', $funnel->style_template) === 'corporate')>Corporate</option>
                        </select>
                    </label>
                    <label class="block space-y-2">
                        <span class="app-text text-sm font-medium">Status</span>
                        <select name="status" class="app-input w-full rounded-xl px-4 py-3 text-sm outline-none transition focus:border-red-700">
                            <option value="draft" @selected(old('status', $funnel->status) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $funnel->status) === 'published')>Published</option>
                        </select>
                    </label>
                </div>

                <div class="flex items-center gap-3">
                    <x-ui.button type="submit">Update Funnel</x-ui.button>
                    <a href="{{ route('funnels.show', $funnel) }}"><x-ui.button variant="ghost" type="button">Back</x-ui.button></a>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
