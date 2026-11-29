<x-layouts.app title="Ringkasan Pesanan & Konfirmasi">

    <x-navbar variant="subpage" title="Ringkasan Pesanan" :backUrl="route('checkout.payment')" />

    <form id="checkout-place-order-form" method="POST" action="{{ route('checkout.place') }}" class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28">
        @csrf

        @if($stockBlocked ?? false)
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                <p>Stok berubah sebelum checkout. Pesanan belum bisa dibuat sampai jumlah item disesuaikan.</p>
                <a href="{{ route('cart.index') }}" class="inline-block mt-2 font-bold underline">Kembali ke Keranjang &amp; Sesuaikan</a>
            </div>
        @endif

        <!-- Produk & Desain -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#191c1d]">Produk &amp; Desain</h3>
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
                        @php $state = ($stockStates ?? [])[$ci->id] ?? null; @endphp
                        @if($state && $state['has_issue'])
                            <span class="inline-block mt-1 text-[10px] font-bold text-red-700 bg-red-50 border border-red-200 rounded px-1.5 py-0.5">
                                {{ $state['label'] }} — sesuaikan jumlah
                            </span>
                        @elseif($state)
                            <span class="inline-block mt-1 text-[10px] font-semibold text-emerald-700">{{ $state['label'] }}</span>
                        @endif
                    </div>
                </div>
            @empty
                @php
                    $meta = $fallbackDesign?->metadata ?? [];
                    $thumb = $fallbackDesign?->preview_image_url ?? $fallbackDesign?->product?->image_url ?? '';
                @endphp
                <div class="flex items-center gap-3">
                    <img src="{{ $thumb }}" alt="Produk Custom" class="w-16 h-16 rounded-xl object-contain bg-slate-100">
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">{{ $fallbackDesign?->product?->name ?? 'Produk Custom Ciptaloka' }}</h4>
                        <p class="text-[11px] text-[#58413b]">{{ $meta['product_color_name'] ?? 'Putih' }} • {{ $meta['device_model'] ?? ($meta['product_size'] ?? 'L') }}</p>
                        <span class="text-xs font-bold text-[#f26b45] mt-1 block">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Alamat & Pengiriman dari Database -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                <h3 class="text-sm font-bold text-[#191c1d]">Pengiriman</h3>
                <span class="text-[#f26b45] font-bold">{{ $cart?->courier_service ?? 'JNE Reguler' }}</span>
            </div>
            @if($address)
                <p class="text-[#191c1d] font-semibold">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                <p class="text-slate-500">{{ $address->full_address }}, {{ $address->city }} {{ $address->postal_code }}</p>
            @else
                <p class="text-slate-500">Alamat belum dipilih. <a href="{{ route('checkout.address') }}" class="text-[#f26b45] font-bold underline">Pilih alamat</a></p>
            @endif
            @if($cart?->delivery_note)
                <p class="text-[11px] text-amber-700 bg-amber-50 rounded px-2 py-1">Catatan: {{ $cart->delivery_note }}</p>
            @endif
        </div>

        <!-- Metode Pembayaran Terpilih -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center justify-between text-xs">
            <div>
                <span class="font-bold text-[#191c1d] block uppercase">{{ str_replace('_', ' ', $cart?->payment_method ?? 'BCA VA') }}</span>
                <span class="text-[11px] text-slate-500">Upload bukti transfer setelah konfirmasi pesanan</span>
            </div>
            <a href="{{ route('checkout.payment') }}" class="text-xs font-bold text-[#f26b45] hover:underline">Ubah</a>
        </div>

        <!-- Rincian Pembayaran -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <h3 class="text-sm font-bold text-[#191c1d] pb-1 border-b border-slate-100">Rincian Pembayaran</h3>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Subtotal Produk</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Ongkir ({{ $cart?->courier ?? 'JNE' }})</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Asuransi Pengiriman</span>
                <span class="font-bold text-[#191c1d]">Rp{{ number_format($insuranceFee, 0, ',', '.') }}</span>
            </div>
            @if(($couponDiscount ?? 0) > 0)
            <div class="flex items-center justify-between text-[#047857] font-semibold">
                <span>Diskon Kupon</span>
                <span>-Rp{{ number_format($couponDiscount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($pointsDiscount > 0)
            <div class="flex items-center justify-between text-[#047857] font-semibold bg-emerald-50 p-2 rounded-lg">
                <span>Potongan Poin Cipta</span>
                <span>-Rp{{ number_format($pointsDiscount, 0, ',', '.') }}</span>
            </div>
            @endif
            <hr class="border-slate-100">
            <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                <span>Total Tagihan</span>
                <span class="text-[#f26b45] text-lg">Rp{{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>

            <div class="hidden md:flex pt-2">
                <button type="submit" {{ ($stockBlocked ?? false) ? 'disabled' : '' }}
                        class="w-full h-11 font-bold text-sm rounded-xl shadow-md
                            {{ ($stockBlocked ?? false) ? 'bg-slate-200 text-slate-500 cursor-not-allowed' : 'bg-[#f26b45] hover:bg-[#e0552f] text-white' }}">
                    {{ ($stockBlocked ?? false) ? 'Stok Berubah — Perbaiki Keranjang' : 'Buat Pesanan & Upload Bukti Bayar →' }}
                </button>
            </div>
        </div>

    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp{{ number_format($totalAmount, 0, ',', '.') }}"
                           originalTotal=""
                           discountBadge="Konfirmasi Akhir Pesanan"
                           btnText="Buat Pesanan"
                           btnType="submit"
                           form="checkout-place-order-form"
                           :disabled="$stockBlocked ?? false"
                           disabledText="Stok Berubah" />
        </div>
    @endsection

</x-layouts.app>
