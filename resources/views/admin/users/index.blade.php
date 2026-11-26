@extends('layouts.admin')
@section('title', 'Pengguna')
@section('breadcrumb')
    <span class="text-gray-700 font-medium">Pengguna</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <h1 class="text-xl font-bold text-gray-800">Daftar Pengguna</h1>
</div>

<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau email…"
           class="flex-1 min-w-56 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    <select name="role" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        <option value="">Semua Role</option>
        @foreach(['super_admin','admin','staff','customer'] as $r)
            <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $r)) }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Cari</button>
    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Poin</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Bergabung</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($users as $user)
            @php
            $roleBadge = match($user->role) {
                'super_admin' => 'bg-purple-100 text-purple-700',
                'admin'       => 'bg-orange-100 text-orange-700',
                'staff'       => 'bg-teal-100 text-teal-700',
                default       => 'bg-gray-100 text-gray-500',
            };
            @endphp
            <tr x-data="{ confirm: false }">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-xs">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">{{ $user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $user->email }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $roleBadge }}">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ number_format($user->loyalty_points ?? 0) }} pts</td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-5 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Detail</a>
                        @if(auth()->user()->role === 'super_admin')
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Role</a>
                        @if($user->id !== auth()->id())
                        <button @click="confirm = true"
                                class="text-xs px-3 py-1 rounded-lg border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                        @endif
                        @endif

                        <div x-show="confirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
                            <div class="bg-white rounded-xl shadow-xl p-6 max-w-xs w-full">
                                <h3 class="font-semibold text-gray-800 mb-2">Hapus Pengguna?</h3>
                                <p class="text-sm text-gray-500 mb-5">Pengguna <strong>{{ $user->name }}</strong> akan dihapus.</p>
                                <div class="flex gap-3">
                                    <button @click="confirm = false" class="flex-1 py-2 border border-gray-200 rounded-lg text-sm text-gray-600">Batal</button>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-12 text-gray-400">Tidak ada pengguna ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
