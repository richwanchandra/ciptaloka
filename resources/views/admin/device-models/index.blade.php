@extends('layouts.admin')
@section('title', 'Tipe Perangkat')
@section('breadcrumb')
    <span class="text-gray-500">Studio Kustom</span>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Tipe Perangkat (Casing HP)</span>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    @if(auth()->user()->role !== 'staff')
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 self-start">
        <h2 class="font-semibold text-gray-800 text-sm mb-4">Tambah Tipe Perangkat Baru</h2>
        <form method="POST" action="{{ route('admin.device-models.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Merek (Brand)</label>
                <input type="text" name="brand" required placeholder="Mis. Apple, Samsung, Xiaomi"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Model HP</label>
                <input type="text" name="model_name" required placeholder="Mis. iPhone 16 Pro Max"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tambahan Harga (Rp)</label>
                <input type="number" name="additional_price" value="0" min="0"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Stok Awal (pcs)</label>
                    <input type="number" name="stock" value="100" min="0" required
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Batas Menipis</label>
                    <input type="number" name="low_stock_threshold" value="5" min="0"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Produk Casing Terkait</label>
                <div class="space-y-1 max-h-32 overflow-y-auto border border-gray-100 rounded-lg p-2">
                    @foreach($customProducts as $cp)
                    <label class="flex items-center gap-2 text-xs text-gray-700">
                        <input type="checkbox" name="product_ids[]" value="{{ $cp->id }}" checked class="rounded text-orange-500">
                        {{ $cp->name }}
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Camera Mask PNG (Opsional)</label>
                <input type="file" name="camera_mask" accept=".png,.webp" class="w-full text-xs">
            </div>
            <button type="submit" class="w-full py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Simpan Perangkat
            </button>
        </form>
    </div>
    @endif

    <div class="lg:col-span-2 space-y-4">
        <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex flex-wrap gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Cari model HP…" class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm">
            <select name="brand" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
                <option value="">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" {{ request('brand') === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Filter</button>
        </form>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-left text-xs text-gray-500 uppercase">
                        <th class="px-5 py-3">Merek & Model</th>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Stok</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($devices as $device)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-semibold text-gray-800">{{ $device->brand }} {{ $device->model_name }}</div>
                            <div class="text-xs text-gray-400">+Rp{{ number_format($device->additional_price, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $device->products->pluck('name')->join(', ') ?: 'Belum di-assign' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <span class="font-bold {{ $device->stock <= 0 ? 'text-red-600' : ($device->stock <= $device->low_stock_threshold ? 'text-amber-600' : 'text-gray-800') }}">
                                    {{ $device->stock }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold
                                    {{ $device->stock <= 0 ? 'bg-red-100 text-red-700' : ($device->stock <= $device->low_stock_threshold ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-700') }}">
                                    {{ $device->stock <= 0 ? 'Habis' : ($device->stock <= $device->low_stock_threshold ? 'Menipis' : 'Aman') }}
                                </span>
                            </div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Batas: {{ $device->low_stock_threshold }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $device->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $device->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            @if(auth()->user()->role !== 'staff')
                            @php
                                $deviceTarget = [[
                                    'key' => 'device-' . $device->id,
                                    'product_id' => $device->products->first()?->id,
                                    'product_name' => $device->products->pluck('name')->join(', ') ?: 'Casing HP',
                                    'target_type' => 'device',
                                    'target_id' => $device->id,
                                    'label' => $device->label,
                                    'sku' => $device->slug,
                                    'stock' => (int) $device->stock,
                                    'threshold' => (int) $device->low_stock_threshold,
                                ]];
                            @endphp
                            <div class="flex flex-wrap gap-2">
                                <x-admin.stock-adjust :targets="$deviceTarget" label="Restock" />
                                <form method="POST" action="{{ route('admin.device-models.toggle', $device) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs px-2.5 py-1 rounded border border-gray-200 hover:bg-gray-50">Toggle</button>
                                </form>
                                <form method="POST" action="{{ route('admin.device-models.destroy', $device) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs px-2.5 py-1 rounded border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-10 text-gray-400">Belum ada tipe perangkat.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($devices->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">{{ $devices->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
