@extends('layouts.admin')
@section('title', 'Ubah Role')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700">Pengguna</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">Ubah Role: {{ $user->name }}</span>
@endsection

@section('content')
<div class="max-w-sm">
    <h1 class="text-xl font-bold text-gray-800 mb-5">Ubah Role Pengguna</h1>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                <div class="text-xs text-gray-400">{{ $user->email }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role Baru</label>
                <div class="space-y-2">
                    @foreach(['super_admin' => ['Super Admin', 'Akses penuh ke semua fitur'],
                               'admin'       => ['Admin', 'Kelola produk, pesanan, pengguna'],
                               'staff'       => ['Staff', 'Lihat & update status pesanan'],
                               'customer'    => ['Customer', 'Pengguna biasa (tidak ada akses admin)']] as $value => [$label, $desc])
                    <label class="flex items-start gap-3 p-3 border rounded-lg cursor-pointer hover:border-orange-300 {{ $user->role === $value ? 'border-primary bg-orange-50' : 'border-gray-200' }}">
                        <input type="radio" name="role" value="{{ $value }}" {{ $user->role === $value ? 'checked' : '' }}
                               class="mt-0.5 text-orange-500 focus:ring-orange-400">
                        <div>
                            <div class="text-sm font-medium text-gray-800">{{ $label }}</div>
                            <div class="text-xs text-gray-400">{{ $desc }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}"
                   class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg transition-colors">
                    Simpan Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
