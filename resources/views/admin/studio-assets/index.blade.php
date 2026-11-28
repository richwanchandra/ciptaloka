@extends('layouts.admin')
@section('title', 'Aset & Clipart Studio')
@section('breadcrumb')
    <span class="text-gray-500">Studio Kustom</span>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Aset & Clipart</span>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    {{-- Left: Forms for Category & Asset Upload --}}
    <div class="space-y-5">
        @if(auth()->user()->role !== 'staff')
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-800 text-sm mb-3">Unggah Clipart / Template Studio</h2>
            <form method="POST" action="{{ route('admin.studio-assets.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Judul Aset</label>
                    <input type="text" name="title" required placeholder="Mis. Badge Retro 1990"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="studio_asset_category_id" required class="w-full px-2.5 py-2 border border-gray-200 rounded-lg text-xs">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Tipe</label>
                        <select name="type" required class="w-full px-2.5 py-2 border border-gray-200 rounded-lg text-xs">
                            <option value="clipart">Clipart</option>
                            <option value="template">Template</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">File Gambar (PNG / SVG / WEBP)</label>
                    <input type="file" name="asset_file" accept=".png,.svg,.webp,.jpg,.jpeg" required
                           class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700 file:font-semibold">
                </div>
                <button type="submit" class="w-full py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                    Simpan ke Studio
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-800 text-sm mb-3">Kategori Aset Studio</h2>
            <form method="POST" action="{{ route('admin.studio-asset-categories.store') }}" class="flex gap-2 mb-4">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori baru…"
                       class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none">
                <button type="submit" class="px-3 py-2 bg-gray-800 text-white text-xs font-semibold rounded-lg">Tambah</button>
            </form>
            <div class="divide-y divide-gray-50 text-xs">
                @foreach($categories as $cat)
                <div class="py-2 flex items-center justify-between">
                    <span class="font-medium text-gray-700">{{ $cat->name }} <span class="text-gray-400">({{ $cat->assets_count }})</span></span>
                    @if($cat->assets_count === 0)
                    <form method="POST" action="{{ route('admin.studio-asset-categories.destroy', $cat) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right: Assets Grid --}}
    <div class="lg:col-span-2 space-y-4">
        <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex flex-wrap gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Cari aset…" class="flex-1 min-w-44 px-3 py-2 border border-gray-200 rounded-lg text-sm">
            <select name="category_id" class="px-3 py-2 border border-gray-200 rounded-lg text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Filter</button>
        </form>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 p-4">
                @forelse($assets as $asset)
                <div class="border border-gray-100 rounded-xl p-3 flex flex-col gap-2 bg-gray-50/40">
                    <div class="aspect-square rounded-lg bg-white border border-gray-100 flex items-center justify-center p-2 overflow-hidden">
                        <img src="{{ $asset->file_url }}" alt="{{ $asset->title }}" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-gray-800 truncate">{{ $asset->title }}</div>
                        <div class="text-[10px] text-gray-400">{{ $asset->category->name ?? '-' }} • {{ strtoupper($asset->type) }}</div>
                    </div>
                    @if(auth()->user()->role !== 'staff')
                    <div class="flex items-center gap-1.5 pt-1 border-t border-gray-100">
                        <form method="POST" action="{{ route('admin.studio-assets.toggle', $asset) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full py-1 rounded text-[10px] font-semibold {{ $asset->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $asset->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.studio-assets.destroy', $asset) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2 py-1 rounded text-[10px] font-semibold bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                    @endif
                </div>
                @empty
                <div class="col-span-full text-center py-12 text-gray-400 text-sm">Belum ada aset studio.</div>
                @endforelse
            </div>
            @if($assets->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">{{ $assets->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
