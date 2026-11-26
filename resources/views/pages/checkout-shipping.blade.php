<x-layouts.app title="Opsi Pengiriman">

    <x-navbar variant="subpage" title="Opsi Pengiriman" :backUrl="route('checkout.address')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             selectedCourier: 'JNE',
             insuranceIncluded: true,
             deliveryNote: '',
             get baseShipping() { return 15000; },
             get insuranceFee() { return this.insuranceIncluded ? 1000 : 0; },
             get totalShipping() { return this.baseShipping + this.insuranceFee; },
             formatRupiah(num) {
                 return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
             }
         }">

        <!-- Stepper (Step 3 Active) (Figma 102:4361) -->
        <x-stepper :step="3" />

        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#191c1d]">Pilih Ekspedisi & Layanan</h3>
            <span class="text-xs text-slate-400">Total berat: 0.3 kg</span>
        </div>

        <!-- Shipping Courier Radio List: 1 col on mobile, 2 cols on tablet -->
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
                                    <span class="px-1.5 py-0.2 rounded-full bg-emerald-100 text-emerald-800 text-[9px] font-bold">
                                        {{ $opt['badge'] }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-[11px] text-[#58413b]">Estimasi: {{ $opt['etd'] }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-[#191c1d]">{{ $opt['price'] }}</span>
                        <input type="radio" 
                               name="shipping_courier" 
                               value="{{ $opt['courier'] }}" 
                               x-model="selectedCourier" 
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </div>
                </label>
            @endforeach
        </div>

        <!-- Shipping Insurance Checkbox -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-start gap-3">
            <input type="checkbox" 
                   id="insurance" 
                   x-model="insuranceIncluded" 
                   class="mt-0.5 w-4 h-4 text-[#f26b45] rounded-sm focus:ring-[#f26b45] accent-[#f26b45]">
            <label for="insurance" class="cursor-pointer">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-[#191c1d]">Asuransi Pengiriman Paket</span>
                    <span class="text-xs font-bold text-[#f26b45]">+Rp1.000</span>
                </div>
                <p class="text-[11px] text-[#58413b] leading-relaxed mt-0.5">
                    Jaminan ganti rugi 100% penuh bila paket rusak, hilang, atau salah handling oleh pihak kurir.
                </p>
            </label>
        </div>

        <!-- Catatan Tambahan untuk Kurir -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-1.5">
            <label class="block text-xs font-bold text-[#191c1d]">Catatan Pengiriman (Opsional):</label>
            <input type="text" 
                   x-model="deliveryNote" 
                   placeholder="Contoh: Titip di pos satpam / pagar warna hitam" 
                   class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
        </div>

    </div>

    @section('bottom-bar')
        <x-sticky-dock total="Rp75.000" 
                       originalTotal="" 
                       discountBadge="JNE Reguler 1-2 Hari" 
                       btnText="Lanjut ke Pembayaran" 
                       :btnHref="route('checkout.payment')" />
    @endsection

</x-layouts.app>
