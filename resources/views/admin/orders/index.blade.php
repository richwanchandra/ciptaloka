@extends('layouts.admin')
@section('title', 'Pesanan')
@section('breadcrumb')
    <span class="text-gray-700 font-medium">Pesanan</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <h1 class="text-xl font-bold text-gray-800">Daftar Pesanan</h1>
</div>

{{-- Status Filter Pills --}}
<div class="flex flex-wrap gap-2 mb-5">
    @php
    $statuses = ['','pending_payment','processing','in_production','quality_check','shipped','delivered','cancelled'];
    $labels   = [''=> 'Semua', 'pending_payment'=>'Menunggu Bayar', 'processing'=>'Diproses', 'in_production'=>'Produksi',
                 'quality_check'=>'QC', 'shipped'=>'Dikirim', 'delivered'=>'Terkirim', 'cancelled'=>'Batal'];
    $counts   = $statusCounts;
    @endphp
    @foreach($statuses as $st)
    <a href="{{ route('admin.orders.index', array_merge(request()->except('status','page'), $st ? ['status'=>$st] : [])) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold transition-colors
              {{ request('status', '') === $st
                 ? 'bg-primary text-white'
                 : 'bg-white border border-gray-200 text-gray-600 hover:border-orange-300' }}">
        {{ $labels[$st] }}
        @if($st && isset($counts[$st]))
            <span class="ml-1 {{ request('status') === $st ? 'opacity-80' : 'text-gray-400' }}">({{ $counts[$st] }})</span>
        @endif
    </a>
    @endforeach
</div>

{{-- Search --}}
<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau nama pelanggan…"
           class="flex-1 min-w-56 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    <input type="date" name="date_from" value="{{ request('date_from') }}"
           class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
    <input type="date" name="date_to" value="{{ request('date_to') }}"
           class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Cari</button>
    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                @php
                $badge = match($order->status) {
                    'pending'       => 'bg-yellow-100 text-yellow-700',
                    'processing'    => 'bg-blue-100 text-blue-700',
                    'printing'      => 'bg-purple-100 text-purple-700',
                    'quality_check' => 'bg-indigo-100 text-indigo-700',
                    'shipping'      => 'bg-teal-100 text-teal-700',
                    'delivered'     => 'bg-green-100 text-green-700',
                    'cancelled'     => 'bg-red-100 text-red-700',
                    default         => 'bg-gray-100 text-gray-600',
                };
                @endphp
                <tr>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $order->order_number }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $order->user->name ?? '—' }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-700">{{ $order->formatted_total }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-12 text-gray-400">Tidak ada pesanan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
