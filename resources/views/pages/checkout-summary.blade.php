<x-layouts.app title="Ringkasan Pesanan & Konfirmasi">

    <x-navbar variant="subpage" title="Ringkasan Pesanan" :backUrl="route('checkout.payment')" />

    <form id="checkout-place-order-form" method="POST" action="{{ route('checkout.place') }}" class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28">
        @csrf

        <!-- Produk & Desain (Dari Cart / Snapshot Desain Terbaru) -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#191c1d]">Produk & Desain</h3>
            @forelse($cartItems as $ci)
                @php
                    $snap = $ci->product_snapshot ?? [];
                    $unitPrice = (int) ($snap['unit_price'] ?? $ci->product?->base_price ?? 59000);
                    $thumb = $ci->preview_url ?? ($ci->design?->preview_image_url ?? $ci->product?->image_url);
                @endphp
                <div class="flex items-center gap-3 pb-2 border-b border-slate-50 last:border-0 last:pb-0">
                    <img src="{{ $thumb }}" alt="{{ $snap['name'] ?? 'Custom' }}" class="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-100">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-[#191c1d] truncate">{{ $snap['name'] ?? ($ci->product?->name ?? 'Produk Custom') }}</h4>
                        <p class="text-[11px] text-[#58413b]">
                            Warna {{ $snap['color_name'] ?? 'Putih' }}
                            @if(!empty($snap['size'])) • {{ $snap['size'] }} @endif
                            @if(!empty($snap['device_model'])) • {{ $snap['device_brand'] ?? '' }} {{ $snap['device_model'] }} @endif
                            • {{ $snap['side_label'] ?? 'Depan' }}
                        </p>
                        <span class="text-xs font-bold text-[#f26b45] mt-1 block">Rp{{ number_format($unitPrice, 0, ',', '.') }} × {{ $ci->quantity }}</span>
                    </div>
                </div>
            @empty
                @php
                    $meta = $fallbackDesign?->metadata ?? [];
                    $thumb = $fallbackDesign?->preview_image_url ?? $fallbackDesign?->product?->image_url ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=200&auto=format&fit=crop&q=80';
                @endphp
                <div class="flex items-center gap-3">
                    <img src="{{ $thumb }}" alt="Produk Custom" class="w-16 h-16 rounded-xl object-contain bg-slate-100">
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">{{ $fallbackDesign?->product?->name ?? 'Kaos O-Neck RedMango Custom' }}</h4>
                        <p class="text-[11px] text-[#58413b]">{{ $meta['product_color_name'] ?? 'Putih' }} • {{ $meta['device_model'] ?? ($meta['product_size'] ?? 'L') }}</p>
                        <span class="text-xs font-bold text-[#f26b45] mt-1 block">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Alamat & Pengiriman -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                <h3 class="text-sm font-bold text-[#191c1d]">Pengiriman</h3>
                <span class="text-[#f26b45] font-bold">JNE Reguler</span>
            </div>
            <p class="text-[#58413b]">Budi Santoso (+62 812-8829-1092)</p>
            <p class="text-slate-500">Jl. Tebet Barat Dalam VII No. 14, Jakarta Selatan 12810</p>
        </div>

        <!-- Rincian Pembayaran -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <h3 class="text-sm font-bold text-[#191c1d] pb-1 border-b border-slate-100">Rincian Pembayaran</h3>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Subtotal Produk</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Ongkir (JNE)</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Asuransi Pengiriman</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($insuranceFee, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[#047857] font-semibold bg-emerald-50 p-2 rounded-lg">
                <span>Potongan Poin Cipta</span>
                <span>-Rp{{ number_format($pointsDiscount, 0, ',', '.') }}</span>
            </div>
            <hr class="border-slate-100">
            <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                <span>Total Tagihan</span>
                <span class="text-[#f26b45] text-lg">Rp{{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>
        </div>

    </form>

    @section('bottom-bar')
        <x-sticky-dock total="Rp{{ number_format($totalAmount, 0, ',', '.') }}"
                       originalTotal="Rp{{ number_format($subtotal + $shippingCost + $insuranceFee, 0, ',', '.') }}"
                       discountBadge="Konfirmasi Akhir Pesanan"
                       btnText="Konfirmasi & Bayar"
                       btnType="submit"
                       form="checkout-place-order-form" />
    @endsection

</x-layouts.app>
