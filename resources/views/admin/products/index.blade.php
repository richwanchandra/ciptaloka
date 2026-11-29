@extends('layouts.admin')
@section('title', 'Produk')
@section('breadcrumb')
    <span class="text-gray-500">Katalog</span>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Produk</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <h1 class="text-xl font-bold text-gray-800">Daftar Produk</h1>
    @if(auth()->user()->role !== 'staff')
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 bg-primary hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
    @endif
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    <input name="search" value="{{ request('search') }}" placeholder="Cari nama produk…"
           class="flex-1 min-w-48 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    <select name="category_id" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        <option value="">Semua Status</option>
        <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700">Filter</button>
    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

{{-- Table --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Produk</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Harga</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                <tr x-data="{ confirm: false }">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($product->image_src)
                                <img src="{{ $product->image_src }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center text-xl">🎨</div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-800">{{ $product->name }}</div>
                                <div class="text-xs text-gray-400">{{ $product->slug }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $product->category->name ?? '—' }}</td>
                    <td class="px-5 py-3 font-medium text-gray-700">{{ $product->formatted_price }}</td>
                    <td class="px-5 py-3">
                        @php
                            $stockState = $product->stock_state;
                            $stockTargets = $product->stock_targets;
                        @endphp
                        <div class="flex items-center gap-2">
                            <span class="font-bold {{ $stockState['status'] === 'out' ? 'text-red-600' : ($stockState['status'] === 'low' ? 'text-amber-600' : 'text-gray-800') }}">
                                {{ $stockState['available'] === null ? '∞' : number_format($stockState['available']) }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold
                                {{ $stockState['status'] === 'out' ? 'bg-red-100 text-red-700' : ($stockState['status'] === 'low' ? 'bg-amber-100 text-amber-800' : ($stockState['status'] === 'untracked' ? 'bg-gray-100 text-gray-500' : 'bg-green-100 text-green-700')) }}">
                                {{ $stockState['label'] }}
                            </span>
                        </div>
                        @if(count($stockTargets) > 1)
                            <div class="text-[10px] text-gray-400 mt-0.5">
                                {{ count($stockTargets) }} varian ·
                                <a href="{{ route('admin.products.edit', $product) }}#kelola-stok-varian"
                                   class="text-primary font-semibold hover:underline">kelola stok varian →</a>
                            </div>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-[11px] font-semibold
                            {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if(auth()->user()->role !== 'staff')
                        <div class="flex items-center gap-2 flex-wrap">
                            <x-admin.stock-adjust :targets="$product->stock_targets" label="Stok" />
                            <a href="{{ route('admin.products.studio-config.edit', $product) }}"
                               class="text-xs px-3 py-1 rounded-lg border border-teal-200 text-teal-700 hover:bg-teal-50">Studio</a>
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Edit</a>
                            <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="text-xs px-3 py-1 rounded-lg border {{ $product->is_active ? 'border-orange-200 text-orange-600 hover:bg-orange-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                                    {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <button @click="confirm = true"
                                    class="text-xs px-3 py-1 rounded-lg border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>

                            {{-- Delete Confirm Modal --}}
                            <div x-show="confirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
                                <div class="bg-white rounded-xl shadow-xl p-6 max-w-xs w-full">
                                    <h3 class="font-semibold text-gray-800 mb-2">Hapus Produk?</h3>
                                    <p class="text-sm text-gray-500 mb-5">Produk <strong>{{ $product->name }}</strong> akan dihapus permanen.</p>
                                    <div class="flex gap-3">
                                        <button @click="confirm = false" class="flex-1 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="flex-1">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-full py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <span class="text-xs text-gray-400">Hanya lihat</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-12 text-gray-400">Tidak ada produk ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
