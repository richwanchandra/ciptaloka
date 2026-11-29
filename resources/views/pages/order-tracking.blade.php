<x-layouts.app title="Pelacakan Pesanan {{ $id }}">

    <x-navbar variant="subpage" title="Pelacakan #{{ $id }}" :backUrl="route('account.orders')" />

    <div class="px-4 py-4 flex-1 pb-28 md:pb-8">
        @php
            $thumb = $firstItem?->preview_image_path
                ? '/storage/' . ltrim($firstItem->preview_image_path, '/')
                : ($firstItem?->image_url ?: ($firstItem?->design?->preview_image_url ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=200&auto=format&fit=crop&q=80'));
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            <div class="md:col-span-5 flex flex-col gap-4">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] text-slate-400 font-mono">ID PESANAN</span>
                            <h3 class="text-sm font-black font-mono text-[#191c1d]">#{{ $id }}</h3>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full {{ $order->status === 'delivered' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800' }} border">
                            <span class="text-[11px] font-bold">{{ $statusLabel }}</span>
                        </div>
                    </div>

                    @if($firstItem)
                    <div class="flex items-center gap-3">
                        <img src="{{ $thumb }}" alt="{{ $firstItem->product_name }}" class="w-14 h-14 rounded-lg object-contain bg-slate-50 border border-slate-100">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-[#191c1d] truncate">{{ $firstItem->product_name }}</h4>
                            <p class="text-[11px] text-[#58413b]">{{ $firstItem->variant_description }} • {{ $firstItem->quantity }} pcs</p>
                            <span class="text-xs font-black text-[#f26b45]">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- Payment Verification Status --}}
                    <div class="p-3 rounded-xl border text-xs
                        {{ $order->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' :
                           ($order->payment_status === 'waiting_verification' ? 'bg-blue-50 border-blue-200 text-blue-800' : 'bg-amber-50 border-amber-200 text-amber-900') }}">
                        <div class="font-bold">
                            Status Pembayaran:
                            @if($order->payment_status === 'paid') Terverifikasi Lunas ✓
                            @elseif($order->payment_status === 'waiting_verification') Bukti Terunggah • Menunggu Verifikasi Admin
                            @elseif($order->payment_status === 'rejected') Bukti Ditolak ({{ $order->payment_rejection_reason }})
                            @else Belum Upload Bukti Pembayaran @endif
                        </div>
                        @if($order->payment_status !== 'paid')
                            <a href="{{ route('payment.pending', ['order' => $order->order_number]) }}" class="inline-block mt-1.5 font-bold text-[#f26b45] underline">
                                → Upload / Cek Bukti Pembayaran
                            </a>
                        @endif
                    </div>

                    {{-- Shipping Address & Tracking --}}
                    <div class="bg-slate-50 p-3 rounded-xl text-xs space-y-1">
                        <div class="font-bold text-[#191c1d]">Pengiriman ({{ $order->courier }} {{ $order->courier_service }})</div>
                        <div class="text-[#58413b]">{{ $order->shipping_recipient_name ?? $order->address?->recipient_name }} • {{ $order->shipping_phone ?? $order->address?->phone }}</div>
                        <div class="text-slate-500 text-[11px]">{{ $order->formatted_shipping_address }}</div>
                        @if($order->tracking_number)
                            <div class="pt-1 font-mono font-bold text-teal-700">No. Resi: {{ $order->tracking_number }}</div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    <span class="text-[#58413b]">Ada kendala pada pesanan ini?</span>
                    <a href="{{ route('support.complaint.create', ['order' => $order->order_number]) }}" class="font-bold text-[#f26b45] hover:underline">
                        Ajukan Komplain
                    </a>
                </div>
            </div>

            <div class="md:col-span-7 flex flex-col gap-4">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <h4 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide mb-4">
                        Riwayat &amp; Timeline Pesanan
                    </h4>

                    <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                        @forelse ($timeline as $item)
                            <div class="relative">
                                <div class="absolute -left-6 top-0 w-4 h-4 rounded-full border-2 border-white shadow-xs flex items-center justify-center {{ $item['done'] ? ($item['current'] ?? false ? 'bg-[#f26b45] ring-4 ring-[#ffdbd1]' : 'bg-[#047857]') : 'bg-slate-300' }}">
                                    @if($item['done'] && !($item['current'] ?? false))
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <h5 class="text-xs font-bold {{ $item['current'] ?? false ? 'text-[#f26b45]' : ($item['done'] ? 'text-[#191c1d]' : 'text-slate-400') }}">
                                        {{ $item['title'] }}
                                    </h5>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $item['time'] }}</span>
                                    <p class="text-[11px] text-[#58413b] mt-1 leading-relaxed">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada catatan timeline.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('support.contact') }}" class="flex-1 h-11 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md">
                Hubungi Bantuan
            </a>
        </div>
    @endsection

</x-layouts.app>
