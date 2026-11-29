@extends('layouts.admin')
@section('title', 'Riwayat Mutasi Stok')
@section('breadcrumb')
    <a href="{{ route('admin.stock.index') }}" class="text-gray-500 hover:text-gray-700">Manajemen Stok</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Riwayat Mutasi</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Riwayat Mutasi Stok</h1>
        <p class="text-xs text-gray-400 mt-0.5">Audit trail setiap stok masuk, keluar, penyesuaian, dan pengembalian.</p>
    </div>
    <a href="{{ route('admin.stock.index') }}"
       class="inline-flex items-center gap-2 bg-primary hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
        Kembali ke Manajemen Stok
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">SKU Habis</div>
        <div class="text-2xl font-bold text-red-600 mt-1">{{ $summary['out'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">SKU Menipis</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['low'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">Total Unit</div>
        <div class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_units']) }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="text-xs text-gray-500">Total SKU</div>
        <div class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['total'] }}</div>
    </div>
</div>

<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    <input name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan / produk / catatan…"
           class="flex-1 min-w-52 px-3 py-2 border border-gray-200 rounded-lg text-sm">
    <select name="product_id" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <option value="">Semua Produk</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}" {{ (int) request('product_id') === $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
        @endforeach
    </select>
    <select name="type" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <option value="">Semua Tipe</option>
        @foreach(['in' => 'Stok Masuk', 'out' => 'Stok Keluar', 'return' => 'Pengembalian', 'adjustment' => 'Penyesuaian'] as $value => $label)
            <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700">Filter</button>
    <a href="{{ route('admin.stock.movements') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Produk / Target</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Qty</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Stok</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Referensi</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Oleh</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($movements as $movement)
                    @php
                        $typeBadge = match($movement->type) {
                            'in' => 'bg-green-100 text-green-700',
                            'out' => 'bg-red-100 text-red-700',
                            'return' => 'bg-blue-100 text-blue-700',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-5 py-3 text-xs text-gray-500 whitespace-nowrap">
                            {{ $movement->created_at?->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $movement->created_at?->format('H:i') }} WIB</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="text-xs font-medium text-gray-800">{{ $movement->product?->name ?? 'Produk dihapus' }}</div>
                            <div class="text-[11px] text-gray-500">{{ $movement->target_label }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $typeBadge }}">{{ $movement->type_label }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-bold {{ $movement->quantity < 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                        </td>
                        <td class="px-5 py-3 text-center text-xs text-gray-500 whitespace-nowrap">
                            {{ $movement->stock_before }} <span class="text-gray-300">→</span> <strong class="text-gray-700">{{ $movement->stock_after }}</strong>
                        </td>
                        <td class="px-5 py-3 text-xs">
                            @if($movement->order)
                                <a href="{{ route('admin.orders.show', $movement->order) }}" class="text-primary hover:underline font-semibold">
                                    {{ $movement->order->order_number }}
                                </a>
                            @else
                                <span class="text-gray-500">{{ $movement->reference_label }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-600">{{ $movement->user?->name ?? 'Sistem' }}</td>
                        <td class="px-5 py-3 text-xs text-gray-500 max-w-xs truncate" title="{{ $movement->notes }}">{{ $movement->notes ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-12 text-gray-400">Belum ada mutasi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">{{ $movements->links() }}</div>
    @endif
</div>
@endsection
