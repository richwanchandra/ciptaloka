@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700">Pesanan</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">{{ $order->order_number }}</span>
@endsection

@section('content')
@php
$statusOptions = ['pending_payment','processing','in_production','quality_check','shipped','delivered','cancelled','refunded'];
$badge = fn($s) => match($s) {
    'pending','pending_payment' => 'bg-yellow-100 text-yellow-700',
    'processing'                => 'bg-blue-100 text-blue-700',
    'printing','in_production'  => 'bg-purple-100 text-purple-700',
    'quality_check'             => 'bg-indigo-100 text-indigo-700',
    'shipping','shipped'        => 'bg-teal-100 text-teal-700',
    'delivered'                 => 'bg-green-100 text-green-700',
    'cancelled','refunded'      => 'bg-red-100 text-red-700',
    default                     => 'bg-gray-100 text-gray-600',
};
@endphp

<div class="grid lg:grid-cols-3 gap-5">

    {{-- Left: Order Details --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Header Card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $order->order_number }}</h1>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
                <span class="px-3 py-1.5 rounded-full text-sm font-semibold {{ $badge($order->status) }}">
                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>

            {{-- Items --}}
            <div class="border border-gray-100 rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead><tr class="bg-gray-50">
                        <th class="px-4 py-2 text-left text-xs text-gray-500">Produk</th>
                        <th class="px-4 py-2 text-right text-xs text-gray-500">Qty</th>
                        <th class="px-4 py-2 text-right text-xs text-gray-500">Subtotal</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($order->items as $item)
                        @php
                            $prodSnap = $item->product_snapshot ?? [];
                            $desSnap = $item->design_snapshot ?? [];
                            $previewUrl = $item->preview_image_path
                                ? '/storage/' . ltrim($item->preview_image_path, '/')
                                : ($item->design?->preview_file_path
                                    ? '/storage/' . ltrim($item->design->preview_file_path, '/')
                                    : ($item->design?->metadata['uploaded_image_url'] ?? $item->image_url));
                            $hasRaw = (bool) ($item->raw_file_path ?? $item->design?->raw_file_path);
                            $hasPreview = (bool) ($item->preview_image_path ?? $item->design?->preview_file_path ?? $item->design?->metadata['uploaded_image_url'] ?? null);
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-gray-700">
                                <div class="flex items-start gap-3">
                                    @if($previewUrl)
                                        <img src="{{ $previewUrl }}" alt="Preview Desain" class="w-16 h-16 rounded-lg object-contain border border-gray-200 bg-gray-50 shrink-0">
                                    @endif
                                    <div class="space-y-1">
                                        <div class="font-semibold text-gray-800">{{ $prodSnap['name'] ?? $item->product_name ?? $item->product?->name ?? 'Produk Custom' }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $item->variant_description }}
                                            @if(!empty($prodSnap['device_model']))
                                                • HP: <strong>{{ $prodSnap['device_brand'] ?? '' }} {{ $prodSnap['device_model'] }}</strong>
                                            @endif
                                        </div>
                                        @if(!empty($desSnap['custom_text']) || $item->design?->custom_text)
                                            <div class="text-xs text-gray-600">Teks: "<span class="font-semibold">{{ $desSnap['custom_text'] ?? $item->design?->custom_text }}</span>"</div>
                                        @endif
                                        @if($item->customization_notes)
                                            <div class="text-xs text-amber-700 bg-amber-50 px-2 py-1 rounded">Catatan: {{ $item->customization_notes }}</div>
                                        @endif
                                        <div class="flex flex-wrap gap-2 pt-1">
                                            @if($hasRaw)
                                                <a href="{{ route('admin.orders.design.download', [$order, $item, 'raw']) }}"
                                                   class="text-[11px] font-semibold px-2.5 py-1 rounded bg-orange-50 text-primary border border-orange-200 hover:bg-orange-100">
                                                    ↓ Unduh File Raw
                                                </a>
                                            @endif
                                            @if($hasPreview)
                                                <a href="{{ route('admin.orders.design.download', [$order, $item, 'preview']) }}"
                                                   class="text-[11px] font-semibold px-2.5 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200">
                                                    ↓ Unduh Preview
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-600 align-top">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right font-medium text-gray-700 align-top">
                                Rp{{ number_format(($item->subtotal ?: ($item->price * $item->quantity)), 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals --}}
            <div class="mt-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>{{ $order->formatted_subtotal }}</span></div>
                @if($order->points_discount > 0)
                <div class="flex justify-between text-green-600"><span>Diskon Poin</span><span>{{ $order->formatted_discount }}</span></div>
                @endif
                <div class="flex justify-between text-gray-600"><span>Ongkos Kirim</span><span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold text-gray-800 border-t border-gray-100 pt-1.5">
                    <span>Total</span><span class="text-primary">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        {{-- Status Timeline --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-700 text-sm mb-4">Riwayat Status</h2>
            <div class="space-y-3">
                @forelse($order->statusLogs as $log)
                <div class="flex gap-3">
                    <div class="w-2 h-2 mt-1.5 rounded-full {{ $log->is_current ? 'bg-primary ring-4 ring-orange-100' : ($log->is_completed ? 'bg-green-500' : 'bg-gray-300') }} shrink-0"></div>
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $log->stage_title }}</div>
                        <div class="text-xs text-gray-400">{{ $log->stage_description }}</div>
                        <div class="text-xs text-gray-300 mt-0.5">{{ $log->stage_time_text ?? $log->created_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400">Belum ada riwayat status.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right: Customer & Update Status --}}
    <div class="space-y-5">

        {{-- Customer Info --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-700 text-sm mb-3">Informasi Pelanggan</h2>
            <div class="space-y-2 text-sm">
                <div><span class="text-gray-500">Nama:</span> <span class="font-medium text-gray-800 ml-1">{{ $order->user->name ?? '—' }}</span></div>
                <div><span class="text-gray-500">Email:</span> <span class="ml-1 text-gray-600">{{ $order->user->email ?? '—' }}</span></div>
                <div><span class="text-gray-500">Telp:</span> <span class="ml-1 text-gray-600">{{ $order->user->phone ?? '—' }}</span></div>
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-700 text-sm mb-3">Pembayaran</h2>
            <div class="space-y-2 text-sm">
                <div><span class="text-gray-500">Metode:</span> <span class="ml-1 text-gray-700 uppercase font-medium">{{ $order->payment_method ?? '—' }}</span></div>
                <div><span class="text-gray-500">Status:</span>
                    <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $order->payment_status ?? 'pending' }}
                    </span>
                </div>
                @if($order->va_number)
                <div><span class="text-gray-500">VA:</span> <span class="ml-1 font-mono text-gray-700">{{ $order->va_number }}</span></div>
                @endif
            </div>
        </div>

        {{-- Update Status --}}
        @if(in_array(auth()->user()->role, ['super_admin', 'admin', 'staff']))
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-semibold text-gray-700 text-sm mb-3">Perbarui Status</h2>
            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                    @foreach($statusOptions as $st)
                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                    </option>
                    @endforeach
                </select>
                <textarea name="notes" placeholder="Catatan (opsional)…" rows="2"
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300"></textarea>
                <button type="submit"
                        class="w-full py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg transition-colors">
                    Simpan Status
                </button>
            </form>
        </div>
        @endif

    </div>
</div>
@endsection
