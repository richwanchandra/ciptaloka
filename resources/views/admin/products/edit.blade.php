@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('breadcrumb')
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">Produk</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Edit: {{ $product->name }}</span>
@endsection

@section('content')
<div class="max-w-5xl">
    <h1 class="text-xl font-bold text-gray-800 mb-5">Edit Produk</h1>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" required
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="base_price" value="{{ old('base_price', $product->base_price) }}" min="0" required
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                        <option value="">Pilih kategori…</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Produk (pcs)</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Batas Stok Menipis</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0" required
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="hidden" name="track_stock" value="0">
                        <input type="checkbox" name="track_stock" value="1" {{ old('track_stock', $product->track_stock) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                        Lacak stok produk ini
                    </label>
                </div>
            </div>
            @if(($product->variants_count ?? 0) > 0)
                <p class="text-[11px] text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2 -mt-2">
                    Produk ini memiliki {{ $product->variants_count }} varian. Validasi stok menggunakan stok per varian.
                    <a href="#kelola-stok-varian" class="font-bold underline">Kelola stok varian di bawah →</a>
                </p>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Gambar</label>
                <input type="url" name="image_url" value="{{ old('image_url', $product->image_url) }}"
                       class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                <label for="is_active" class="text-sm text-gray-700">Produk Aktif</label>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}"
                   class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg transition-colors">
                    Perbarui Produk
                </button>
            </div>
        </form>
    </div>

    @if($product->variants->isNotEmpty())
        <div id="kelola-stok-varian" class="bg-white rounded-xl border border-gray-100 shadow-sm mt-6 overflow-hidden">
            <div class="flex flex-wrap items-start justify-between gap-3 px-5 py-4 border-b border-gray-100">
                <div>
                    <h2 class="font-bold text-gray-800 text-sm">Kelola Stok Varian</h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">
                        Kurangi/tambah stok per kombinasi warna &amp; ukuran. Setiap perubahan otomatis tercatat di riwayat mutasi.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] text-gray-500">Total stok varian:</span>
                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-800 text-xs font-bold">
                        {{ number_format($product->variants->sum('stock')) }} pcs
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-left text-xs text-gray-500 uppercase">
                            <th class="px-5 py-3">Varian</th>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Stok</th>
                            <th class="px-5 py-3">Batas</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Ubah Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($product->variants as $variant)
                            @php
                                $variantState = $variant->stock <= 0
                                    ? 'out'
                                    : ($variant->stock <= $variant->low_stock_threshold ? 'low' : 'in');

                                $variantStateLabel = match($variantState) {
                                    'out' => 'Habis',
                                    'low' => 'Menipis',
                                    default => 'Aman',
                                };

                                $variantStateClass = match($variantState) {
                                    'out' => 'bg-red-100 text-red-700',
                                    'low' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-green-100 text-green-700',
                                };

                                $variantTarget = [[
                                    'key' => 'variant-' . $variant->id,
                                    'product_id' => $product->id,
                                    'product_name' => $product->name,
                                    'target_type' => 'variant',
                                    'target_id' => $variant->id,
                                    'label' => $variant->label,
                                    'sku' => $variant->sku,
                                    'stock' => (int) $variant->stock,
                                    'threshold' => (int) $variant->low_stock_threshold,
                                ]];
                            @endphp
                            <tr class="hover:bg-gray-50/60">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full border border-gray-300 shrink-0" style="background:{{ $variant->color_hex }}"></span>
                                        <div>
                                            <div class="font-medium text-gray-800">{{ $variant->color_name }} · {{ $variant->size }}</div>
                                            <div class="text-[10px] text-gray-400">Varian #{{ $variant->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-xs text-gray-500 font-mono">{{ $variant->sku ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    <span class="text-lg font-bold {{ $variantState === 'out' ? 'text-red-600' : ($variantState === 'low' ? 'text-amber-600' : 'text-gray-800') }}">
                                        {{ number_format($variant->stock) }}
                                    </span>
                                    <span class="text-[11px] text-gray-400">pcs</span>
                                </td>
                                <td class="px-5 py-3 text-xs text-gray-500">{{ $variant->low_stock_threshold }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $variantStateClass }}">{{ $variantStateLabel }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <form method="POST" action="{{ route('admin.stock.adjust') }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="target_type" value="variant">
                                            <input type="hidden" name="target_id" value="{{ $variant->id }}">
                                            <input type="hidden" name="mode" value="decrement">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="notes" value="Pengurangan stok varian dari halaman edit produk.">
                                            <input type="hidden" name="anchor" value="kelola-stok-varian">
                                            <button type="submit"
                                                    title="Kurangi 1 pcs"
                                                    {{ $variant->stock <= 0 ? 'disabled' : '' }}
                                                    class="w-9 h-8 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 disabled:opacity-40 disabled:cursor-not-allowed">
                                                −1
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.stock.adjust') }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="target_type" value="variant">
                                            <input type="hidden" name="target_id" value="{{ $variant->id }}">
                                            <input type="hidden" name="mode" value="increment">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="notes" value="Penambahan stok varian dari halaman edit produk.">
                                            <input type="hidden" name="anchor" value="kelola-stok-varian">
                                            <button type="submit"
                                                    title="Tambah 1 pcs"
                                                    class="w-9 h-8 rounded-lg border border-green-200 text-green-700 text-xs font-bold hover:bg-green-50">
                                                +1
                                            </button>
                                        </form>

                                        <x-admin.stock-adjust :targets="$variantTarget" label="Atur" anchor="kelola-stok-varian" />

                                        <a href="{{ route('admin.stock.movements', ['product_id' => $product->id]) }}"
                                           class="text-[11px] px-2.5 py-1.5 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">
                                            Riwayat
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 bg-gray-50/60 border-t border-gray-100 text-[11px] text-gray-500">
                Tombol <strong class="text-red-600">−1</strong> mengurangi stok dan mencatat mutasi <strong>out</strong>.
                Tombol <strong class="text-green-700">+1</strong> menambah stok dan mencatat mutasi <strong>in</strong>.
                Gunakan <strong>Atur</strong> untuk mengubah jumlah tertentu (termasuk set stok baru).
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl border border-dashed border-gray-200 p-5 mt-6 text-center">
            <p class="text-sm font-medium text-gray-700">Produk ini belum memiliki varian.</p>
            <p class="text-xs text-gray-400 mt-1">Tambahkan varian warna/ukuran di halaman Studio Config untuk mulai mengelola stok per kombinasi.</p>
            <a href="{{ route('admin.products.studio-config.edit', $product) }}"
               class="inline-block mt-3 px-4 py-2 bg-primary hover:bg-orange-600 text-white text-xs font-semibold rounded-lg">
                Buka Studio Config
            </a>
        </div>
    @endif
</div>
@endsection
