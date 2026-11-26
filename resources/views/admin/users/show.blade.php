@extends('layouts.admin')
@section('title', 'Detail Pengguna')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700">Pengguna</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">{{ $user->name }}</span>
@endsection

@section('content')
<div class="max-w-2xl space-y-5">

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center text-2xl font-bold text-orange-600">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
                @php
                $roleBadge = match($user->role) {
                    'super_admin' => 'bg-purple-100 text-purple-700',
                    'admin'       => 'bg-orange-100 text-orange-700',
                    'staff'       => 'bg-teal-100 text-teal-700',
                    default       => 'bg-gray-100 text-gray-500',
                };
                @endphp
                <span class="mt-1 inline-block px-2 py-1 rounded-full text-[11px] font-semibold {{ $roleBadge }}">
                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
            </div>
        </div>

        <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div><dt class="text-gray-500">Telepon</dt><dd class="font-medium text-gray-700 mt-0.5">{{ $user->phone ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Poin Loyalitas</dt><dd class="font-medium text-gray-700 mt-0.5">{{ number_format($user->loyalty_points ?? 0) }} poin</dd></div>
            <div><dt class="text-gray-500">Bergabung</dt><dd class="font-medium text-gray-700 mt-0.5">{{ $user->created_at->format('d F Y') }}</dd></div>
        </dl>

        <div class="flex gap-3 mt-6">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">← Kembali</a>
            @if(auth()->user()->role === 'super_admin')
            <a href="{{ route('admin.users.edit', $user) }}"
               class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-orange-600 transition-colors">Ubah Role</a>
            @endif
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-700 text-sm">Pesanan Terbaru</h2>
        </div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-gray-50">
                @forelse($user->orders as $order)
                <tr>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $order->order_number }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $order->formatted_total }}</td>
                    <td class="px-5 py-3 text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-primary hover:underline">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-6 text-gray-400 text-sm">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
