@extends('layouts.admin')
@section('title', 'Konfigurasi Studio: ' . $product->name)
@section('breadcrumb')
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">Produk</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Studio Config: {{ $product->name }}</span>
@endsection

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    {{-- 1. Pengaturan Umum Studio & Tipe Perangkat --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-sm mb-4">Pengaturan Studio Produk</h2>
        <form method="POST" action="{{ route('admin.products.studio-config.update', $product) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tipe Mockup Studio</label>
                <select name="mockup_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                    @foreach(['shirt'=>'Kaos (Shirt)','hoodie'=>'Hoodie','mug'=>'Mug','tote'=>'Tote Bag','phone-case'=>'Casing HP','tumbler'=>'Tumbler','photo-print'=>'Cetak Foto'] as $val => $lbl)
                        <option value="{{ $val }}" {{ ($product->mockup_type ?? 'shirt') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="is_customizable" value="0">
                <input type="checkbox" name="is_customizable" value="1" {{ $product->is_customizable ? 'checked' : '' }} class="rounded text-orange-500">
                Aktifkan Kustomisasi Studio untuk Produk Ini
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="hidden" name="requires_device_model" value="0">
                <input type="checkbox" name="requires_device_model" value="1" {{ $product->requires_device_model ? 'checked' : '' }} class="rounded text-orange-500">
                Wajib Pilih Merek & Tipe HP (Khusus Casing)
            </label>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tipe Perangkat yang Didukung</label>
                <div class="max-h-40 overflow-y-auto border border-gray-100 rounded-lg p-3 grid grid-cols-2 gap-1.5">
                    @php $assignedIds = $product->deviceModels->pluck('id')->all(); @endphp
                    @foreach($allDevices as $dev)
                    <label class="flex items-center gap-2 text-xs text-gray-700">
                        <input type="checkbox" name="device_model_ids[]" value="{{ $dev->id }}"
                               {{ in_array($dev->id, $assignedIds, true) ? 'checked' : '' }} class="rounded text-orange-500">
                        {{ $dev->brand }} {{ $dev->model_name }}
                    </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Simpan & Sinkronkan ke Studio
            </button>
        </form>
    </div>

    {{-- 2. Area Cetak & Batas Resolusi --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-sm mb-3">Area Cetak & Validasi Resolusi</h2>
        <div class="space-y-2 mb-4">
            @forelse($product->printSides as $side)
            <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg text-xs">
                <div>
                    <div class="font-bold text-gray-800">{{ $side->label }} ({{ $side->side_key }})</div>
                    <div class="text-gray-500">
                        Koordinat: Top {{ $side->area_top_pct }}%, Left {{ $side->area_left_pct }}%,
                        {{ $side->area_width_pct }}% × {{ $side->area_height_pct }}% | Min: {{ $side->min_image_width_px }}×{{ $side->min_image_height_px }}px
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.products.print-sides.toggle', [$product, $side]) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold {{ $side->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $side->is_active ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </form>
            </div>
            @empty
            <p class="text-xs text-gray-400">Menggunakan area cetak default. Tambahkan sisi cetak kustom di bawah:</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.products.print-sides.store', $product) }}" class="space-y-3 border-t border-gray-100 pt-4">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="side_key" placeholder="Key (mis. depan)" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
                <input type="text" name="label" placeholder="Label (mis. Sisi Depan A3)" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            </div>
            <div class="grid grid-cols-4 gap-2">
                <div><label class="text-[10px] text-gray-500">Top %</label><input type="number" step="0.1" name="area_top_pct" value="20" class="w-full px-2 py-1.5 border rounded text-xs"></div>
                <div><label class="text-[10px] text-gray-500">Left %</label><input type="number" step="0.1" name="area_left_pct" value="25" class="w-full px-2 py-1.5 border rounded text-xs"></div>
                <div><label class="text-[10px] text-gray-500">Width %</label><input type="number" step="0.1" name="area_width_pct" value="50" class="w-full px-2 py-1.5 border rounded text-xs"></div>
                <div><label class="text-[10px] text-gray-500">Height %</label><input type="number" step="0.1" name="area_height_pct" value="60" class="w-full px-2 py-1.5 border rounded text-xs"></div>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div><label class="text-[10px] text-gray-500">Min Width px</label><input type="number" name="min_image_width_px" value="300" class="w-full px-2 py-1.5 border rounded text-xs"></div>
                <div><label class="text-[10px] text-gray-500">Min Height px</label><input type="number" name="min_image_height_px" value="300" class="w-full px-2 py-1.5 border rounded text-xs"></div>
                <div><label class="text-[10px] text-gray-500">Extra Harga Rp</label><input type="number" name="extra_price" value="0" class="w-full px-2 py-1.5 border rounded text-xs"></div>
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold rounded-lg">Tambah Area Cetak</button>
        </form>
    </div>

    {{-- 3. Manajemen Varian Warna & Ukuran --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-sm mb-1">Varian Warna & Ukuran Produk</h2>
        <p class="text-[11px] text-gray-400 mb-3">Stok divalidasi per kombinasi warna + ukuran. Batas peringatan memicu badge stok menipis di dashboard & katalog.</p>
        <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="flex flex-wrap gap-2 mb-4">
            @csrf
            <input type="text" name="color_name" placeholder="Nama Warna (mis. Sage Green)" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <input type="color" name="color_hex" value="#4A7C59" class="h-9 w-12 border border-gray-200 rounded-lg">
            <input type="text" name="size" placeholder="Ukuran (L / One Size)" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs w-32">
            <input type="number" name="stock" value="100" min="0" placeholder="Stok" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs w-24">
            <input type="number" name="low_stock_threshold" value="5" min="0" placeholder="Batas" class="px-3 py-2 border border-gray-200 rounded-lg text-xs w-24">
            <input type="number" name="additional_price" value="0" min="0" placeholder="+Harga" class="px-3 py-2 border border-gray-200 rounded-lg text-xs w-28">
            <button type="submit" class="px-4 py-2 bg-primary text-white text-xs font-semibold rounded-lg">Tambah Varian</button>
        </form>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-2">
            @foreach($product->variants as $v)
            @php
                $variantState = $v->stock <= 0 ? 'out' : ($v->stock <= $v->low_stock_threshold ? 'low' : 'in');
                $variantTarget = [[
                    'key' => 'variant-' . $v->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'target_type' => 'variant',
                    'target_id' => $v->id,
                    'label' => $v->label,
                    'sku' => $v->sku,
                    'stock' => (int) $v->stock,
                    'threshold' => (int) $v->low_stock_threshold,
                ]];
            @endphp
            <div class="p-2.5 border rounded-lg text-xs {{ $variantState === 'out' ? 'border-red-200 bg-red-50/40' : ($variantState === 'low' ? 'border-amber-200 bg-amber-50/30' : 'border-gray-100') }}">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full border border-gray-300" style="background:{{ $v->color_hex }}"></span>
                        <div>
                            <div class="font-semibold">{{ $v->color_name }} • {{ $v->size }}</div>
                            <div class="text-[10px] text-gray-500">
                                Stok: <strong>{{ $v->stock }}</strong> · Batas: {{ $v->low_stock_threshold }}
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $v]) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-[11px]">Hapus</button>
                    </form>
                </div>
                <div class="flex items-center justify-between gap-2 mt-2">
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold
                        {{ $variantState === 'out' ? 'bg-red-100 text-red-700' : ($variantState === 'low' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-700') }}">
                        {{ $variantState === 'out' ? 'Habis' : ($variantState === 'low' ? 'Menipis' : 'Aman') }}
                    </span>
                    <x-admin.stock-adjust :targets="$variantTarget" label="Restock" />
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
