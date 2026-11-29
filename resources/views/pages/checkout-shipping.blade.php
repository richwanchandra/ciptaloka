<x-layouts.app title="Opsi Pengiriman">

    @php
        $selectedShippingOption = collect($shippingOptions)->firstWhere('courier', $cart->courier ?? 'JNE');
        $initialShippingCost = (int) ($selectedShippingOption['raw_price'] ?? 15000);
        $initialInsuranceFee = ($cart->insurance_fee ?? 1000) > 0 ? 1000 : 0;
    @endphp

    <x-navbar variant="subpage" title="Opsi Pengiriman" :backUrl="route('checkout.address')" />

    <form id="checkout-shipping-form" method="POST" action="{{ route('checkout.shipping.select') }}"
          class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
          x-data="{
              selectedCourier: {{ Js::from($cart->courier ?? 'JNE') }},
              insuranceIncluded: {{ ($cart->insurance_fee ?? 1000) > 0 ? 'true' : 'false' }},
              courierCosts: { 'JNE': 15000, 'SiCepat': 22000, 'J&T': 16000 },
              subtotal: {{ $summary['subtotal'] ?? 59000 }},
              get totalShipping() { return (this.courierCosts[this.selectedCourier] || 15000) + (this.insuranceIncluded ? 1000 : 0); },
              formatRupiah(num) { return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
          }"
          @change="$nextTick(() => $dispatch('shipping-total-change', { total: formatRupiah(subtotal + totalShipping) }))">
        @csrf

        <x-stepper :step="3" />

        @if($selectedAddress)
        <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-slate-100 text-xs flex items-start justify-between gap-3">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Dikirim Ke:</span>
                <div class="font-bold text-[#191c1d]">{{ $selectedAddress->recipient_name }} ({{ $selectedAddress->phone }})</div>
                <p class="text-[11px] text-[#58413b]">{{ $selectedAddress->full_address }}, {{ $selectedAddress->city }} {{ $selectedAddress->postal_code }}</p>
            </div>
            <a href="{{ route('checkout.address') }}" class="text-xs font-bold text-[#f26b45] hover:underline shrink-0">Ubah</a>
        </div>
        @endif

        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#191c1d]">Pilih Ekspedisi & Layanan</h3>
            <span class="text-xs text-slate-400">{{ $summary['total_qty'] ?? 1 }} barang</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
            @foreach ($shippingOptions as $opt)
                <label class="bg-white rounded-2xl p-4 shadow-sm border-2 cursor-pointer flex items-center justify-between transition-all"
                       :class="selectedCourier === '{{ $opt['courier'] }}' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-black text-xs text-slate-700">
                            {{ $opt['courier'] }}
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs font-bold text-[#191c1d]">{{ $opt['service'] }}</span>
                                @if($opt['badge'])
                                    <span class="px-1.5 py-0.2 rounded-full bg-emerald-100 text-emerald-800 text-[9px] font-bold">{{ $opt['badge'] }}</span>
                                @endif
                            </div>
                            <span class="text-[11px] text-[#58413b]">Estimasi: {{ $opt['etd'] }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-[#191c1d]">{{ $opt['price'] }}</span>
                        <input type="radio"
                               name="courier"
                               value="{{ $opt['courier'] }}"
                               x-model="selectedCourier"
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </div>
                </label>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-start gap-3">
            <input type="hidden" name="insurance_included" value="0">
            <input type="checkbox"
                   id="insurance"
                   name="insurance_included"
                   value="1"
                   x-model="insuranceIncluded"
                   class="mt-0.5 w-4 h-4 text-[#f26b45] rounded-sm focus:ring-[#f26b45] accent-[#f26b45]">
            <label for="insurance" class="cursor-pointer">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-[#191c1d]">Asuransi Pengiriman Paket</span>
                    <span class="text-xs font-bold text-[#f26b45]">+Rp1.000</span>
                </div>
                <p class="text-[11px] text-[#58413b] leading-relaxed mt-0.5">
                    Jaminan ganti rugi 100% penuh bila paket rusak atau hilang oleh pihak kurir.
                </p>
            </label>
        </div>

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-1.5">
            <label class="block text-xs font-bold text-[#191c1d]">Catatan Pengiriman (Opsional):</label>
            <input type="text"
                   name="delivery_note"
                   value="{{ old('delivery_note', $cart->delivery_note ?? '') }}"
                   placeholder="Contoh: Titip di pos satpam / pagar warna hitam"
                   class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
        </div>

        <div class="hidden md:flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3">
            <span class="text-xs font-semibold text-slate-600">Total setelah ongkir dan asuransi</span>
            <span class="text-sm font-extrabold text-[#191c1d]" x-text="formatRupiah(subtotal + totalShipping)">Rp{{ number_format(($summary['subtotal'] ?? 59000) + $initialShippingCost + $initialInsuranceFee, 0, ',', '.') }}</span>
        </div>

        <div class="hidden md:flex justify-end">
            <button type="submit"
                    class="px-6 h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-md">
                Lanjut ke Pembayaran →
            </button>
        </div>
    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock dynamic-total total="Rp{{ number_format(($summary['subtotal'] ?? 59000) + $initialShippingCost + $initialInsuranceFee, 0, ',', '.') }}"
                           originalTotal=""
                           discountBadge="Pilih Kurir & Lanjutkan"
                           btnText="Lanjut ke Pembayaran"
                           btnType="submit"
                           form="checkout-shipping-form" />
        </div>
    @endsection

</x-layouts.app>
