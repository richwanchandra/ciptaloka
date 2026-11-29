@extends('layouts.admin')
@section('title', 'Manajemen Stok')
@section('breadcrumb')
    <span class="text-gray-500">Katalog</span>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Manajemen Stok</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Manajemen Stok</h1>
        <p class="text-xs text-gray-400 mt-0.5">Monitor stok produk, varian, dan tipe perangkat. Semua perubahan masuk audit trail.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.stock.movements') }}"
           class="inline-flex items-center gap-2 border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg">
            Riwayat Mutasi
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="inline-flex items-center gap-2 bg-primary hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            Daftar Produk
        </a>
    </div>
</div>

{{-- Ringkasan --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">Total SKU dilacak</div>
        <div class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total']) }}</div>
        <div class="text-[11px] text-gray-400 mt-0.5">{{ number_format($summary['total_units']) }} unit tersedia</div>
    </div>
    <div class="bg-white rounded-xl border border-red-100 shadow-sm p-4">
        <div class="text-xs text-red-500">Stok Habis</div>
        <div class="text-2xl font-bold text-red-600 mt-1">{{ number_format($summary['out']) }}</div>
        <div class="text-[11px] text-red-400 mt-0.5">Perlu restock segera</div>
    </div>
    <div class="bg-white rounded-xl border border-amber-100 shadow-sm p-4">
        <div class="text-xs text-amber-600">Stok Menipis</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($summary['low']) }}</div>
        <div class="text-[11px] text-amber-500 mt-0.5">Di bawah batas peringatan</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">Stok Aman</div>
        <div class="text-2xl font-bold text-green-600 mt-1">{{ number_format($summary['in']) }}</div>
        <div class="text-[11px] text-gray-400 mt-0.5">{{ $summary['untracked'] }} tidak dilacak</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    <input name="search" value="{{ $filters['search'] }}" placeholder="Cari produk / varian / SKU…"
           class="flex-1 min-w-52 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    <select name="product_id" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <option value="">Semua Produk</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}" {{ (int) $filters['product_id'] === $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
        @endforeach
    </select>
    <select name="type" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <option value="">Semua Tipe</option>
        <option value="product" {{ $filters['type'] === 'product' ? 'selected' : '' }}>Produk</option>
        <option value="variant" {{ $filters['type'] === 'variant' ? 'selected' : '' }}>Varian</option>
        <option value="device" {{ $filters['type'] === 'device' ? 'selected' : '' }}>Tipe Perangkat</option>
    </select>
    <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <option value="">Semua Status</option>
        <option value="out" {{ $filters['status'] === 'out' ? 'selected' : '' }}>Habis</option>
        <option value="low" {{ $filters['status'] === 'low' ? 'selected' : '' }}>Menipis</option>
        <option value="in" {{ $filters['status'] === 'in' ? 'selected' : '' }}>Aman</option>
        <option value="untracked" {{ $filters['status'] === 'untracked' ? 'selected' : '' }}>Tidak Dilacak</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700">Filter</button>
    <a href="{{ route('admin.stock.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

{{-- Tabel --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Produk / Target</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">SKU</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Batas</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Diperbarui</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($rows as $row)
                    @php
                        $badge = match($row['status']) {
                            'out' => 'bg-red-100 text-red-700',
                            'low' => 'bg-amber-100 text-amber-800',
                            'untracked' => 'bg-gray-100 text-gray-500',
                            default => 'bg-green-100 text-green-700',
                        };
                        $typeLabel = match($row['target_type']) {
                            'variant' => 'Varian',
                            'device' => 'Tipe Perangkat',
                            default => 'Produk',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-800">{{ $row['product_name'] }}</div>
                            <div class="text-xs text-gray-500">{{ $row['label'] }}</div>
                            <span class="inline-block mt-1 text-[10px] font-semibold text-gray-400 uppercase tracking-wide">{{ $typeLabel }}</span>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-400 font-mono">{{ $row['sku'] ?: '—' }}</td>
                        <td class="px-5 py-3">
                            <span class="text-lg font-bold {{ $row['status'] === 'out' ? 'text-red-600' : ($row['status'] === 'low' ? 'text-amber-600' : 'text-gray-800') }}">
                                {{ number_format($row['stock']) }}
                            </span>
                            <span class="text-[11px] text-gray-400">pcs</span>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $row['tracked'] ? $row['threshold'] : '—' }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">{{ $row['status_label'] }}</span>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-400">{{ $row['updated_at']?->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.stock.movements', ['product_id' => $row['product_id']]) }}"
                                   class="text-xs px-2.5 py-1 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">Riwayat</a>
                                <x-admin.stock-adjust :targets="[$row]" label="Restock" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-12 text-gray-400">Tidak ada data stok yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">{{ $rows->links() }}</div>
    @endif
</div>
@endsection
