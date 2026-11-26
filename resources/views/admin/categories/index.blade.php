@extends('layouts.admin')
@section('title', 'Kategori')
@section('breadcrumb')
    <span class="text-gray-700 font-medium">Kategori</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <h1 class="text-xl font-bold text-gray-800">Daftar Kategori</h1>
    @if(auth()->user()->role !== 'staff')
    <a href="{{ route('admin.categories.create') }}"
       class="inline-flex items-center gap-2 bg-primary hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Kategori
    </a>
    @endif
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Subjudul</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $cat)
            <tr x-data="{ confirm: false }">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($cat->image_url)
                            <img src="{{ $cat->image_url }}" class="w-9 h-9 rounded-lg object-cover">
                        @else
                            <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-lg">📦</div>
                        @endif
                        <div>
                            <div class="font-medium text-gray-800">{{ $cat->name }}</div>
                            <div class="text-xs text-gray-400">{{ $cat->slug }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $cat->subtitle ?? '—' }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $cat->products_count }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    @if(auth()->user()->role !== 'staff')
                    <div class="flex gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}"
                           class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Edit</a>
                        <button @click="confirm = true"
                                class="text-xs px-3 py-1 rounded-lg border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>

                        <div x-show="confirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
                            <div class="bg-white rounded-xl shadow-xl p-6 max-w-xs w-full">
                                <h3 class="font-semibold text-gray-800 mb-2">Hapus Kategori?</h3>
                                <p class="text-sm text-gray-500 mb-5">Kategori <strong>{{ $cat->name }}</strong> akan dihapus.</p>
                                <div class="flex gap-3">
                                    <button @click="confirm = false" class="flex-1 py-2 border border-gray-200 rounded-lg text-sm text-gray-600">Batal</button>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="flex-1">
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
            <tr><td colspan="5" class="text-center py-12 text-gray-400">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
