@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <span class="text-gray-700 font-medium">Dashboard</span>
@endsection

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
    $cards = [
        ['label'=>'Total Pesanan',  'value'=> $totalOrders,  'icon'=>'📦', 'bg'=>'bg-orange-50',  'text'=>'text-orange-600'],
        ['label'=>'Total Produk',   'value'=> $totalProducts,'icon'=>'🎨', 'bg'=>'bg-teal-50',    'text'=>'text-teal-600'],
        ['label'=>'Pengguna Aktif', 'value'=> $totalUsers,   'icon'=>'👤', 'bg'=>'bg-blue-50',    'text'=>'text-blue-600'],
        ['label'=>'Tiket Terbuka',  'value'=> $openTickets,  'icon'=>'🎫', 'bg'=>'bg-purple-50',  'text'=>'text-purple-600'],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl {{ $card['bg'] }} flex items-center justify-center text-xl">
            {{ $card['icon'] }}
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($card['value']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Revenue highlight --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <div class="flex items-center justify-between mb-1">
        <span class="text-sm font-semibold text-gray-700">Total Pendapatan (semua waktu)</span>
        <span class="text-xs text-gray-400">Dikecualikan: Batal & Retur</span>
    </div>
    <div class="text-3xl font-bold text-primary">
        Rp{{ number_format($totalRevenue, 0, ',', '.') }}
    </div>
</div>

{{-- Inventory alerts --}}
@if(($stockSummary['out'] ?? 0) + ($stockSummary['low'] ?? 0) > 0)
<div class="bg-white rounded-xl border border-amber-100 shadow-sm mb-6 overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-amber-100 bg-amber-50/50">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                <i data-lucide="triangle-alert" class="w-4 h-4"></i>
            </span>
            <div>
                <h2 class="font-semibold text-gray-800 text-sm">Peringatan Stok</h2>
                <p class="text-[11px] text-gray-500">
                    {{ $stockSummary['out'] }} SKU habis • {{ $stockSummary['low'] }} SKU menipis
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.stock.index', ['status' => 'out']) }}"
               class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-red-100 text-red-700 hover:bg-red-200">Lihat Habis</a>
            <a href="{{ route('admin.stock.index', ['status' => 'low']) }}"
               class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200">Lihat Menipis</a>
        </div>
    </div>
    <div class="divide-y divide-gray-50">
        @foreach($lowStockItems as $stockItem)
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                <div class="min-w-0">
                    <div class="text-sm font-medium text-gray-800 truncate">{{ $stockItem['product_name'] }}</div>
                    <div class="text-xs text-gray-500">
                        {{ $stockItem['label'] }}
                        @if($stockItem['sku']) · <span class="font-mono text-[11px]">{{ $stockItem['sku'] }}</span> @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $stockItem['status'] === 'out' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $stockItem['status'] === 'out' ? 'Habis' : 'Tersisa ' . $stockItem['stock'] . ' pcs' }}
                    </span>
                    <x-admin.stock-adjust :targets="[$stockItem]" label="Restock" />
                </div>
            </div>
        @endforeach
    </div>
    @if($stockSummary['low'] + $stockSummary['out'] > $lowStockItems->count())
        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50 text-right">
            <a href="{{ route('admin.stock.index') }}" class="text-xs font-semibold text-primary hover:underline">
                Lihat semua ({{ $stockSummary['low'] + $stockSummary['out'] }}) →
            </a>
        </div>
    @endif
</div>
@endif

<div class="grid lg:grid-cols-2 gap-6">

    {{-- Recent Orders --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800 text-sm">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-primary hover:underline">Lihat Semua →</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between px-5 py-3">
                <div>
                    <div class="text-sm font-medium text-gray-800">{{ $order->order_number }}</div>
                    <div class="text-xs text-gray-400">{{ $order->user->name ?? '—' }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-semibold text-gray-700">{{ $order->formatted_total }}</div>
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
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $badge }}">
                        {{ $order->status }}
                    </span>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-8">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>

    {{-- Orders by Status --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800 text-sm">Distribusi Status Pesanan</h2>
        </div>
        <div class="p-5 space-y-3">
            @php
            $statusList = ['pending','processing','printing','quality_check','shipping','delivered','cancelled'];
            $total = $ordersByStatus->sum();
            @endphp
            @foreach($statusList as $st)
            @php
            $cnt   = $ordersByStatus[$st] ?? 0;
            $pct   = $total > 0 ? round(($cnt / $total) * 100) : 0;
            $color = match($st) {
                'pending'       => 'bg-yellow-400',
                'processing'    => 'bg-blue-400',
                'printing'      => 'bg-purple-400',
                'quality_check' => 'bg-indigo-400',
                'shipping'      => 'bg-teal-400',
                'delivered'     => 'bg-green-400',
                default         => 'bg-red-400',
            };
            @endphp
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="text-gray-600 capitalize">{{ str_replace('_', ' ', $st) }}</span>
                    <span class="font-medium text-gray-700">{{ $cnt }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div class="{{ $color }} h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

@endsection
