<x-layouts.app title="Keranjang Belanja">

    <x-navbar variant="subpage" title="Keranjang Belanja (1)" :backUrl="route('home')" />

    <div class="px-4 py-3 flex-1 pb-28 md:pb-8"
         x-data="{
             qty: 1,
             voucherCode: '',
             voucherApplied: false,
             get price() { return 59000; },
             get subtotal() { return this.price * this.qty; },
             get discount() { return this.voucherApplied ? 10000 : 0; },
             get total() { return this.subtotal - this.discount; },
             formatRupiah(num) {
                 return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
             }
         }">

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols (7/5 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN (Mobile Full / Tablet 7 cols): Stepper & Items List -->
            <div class="md:col-span-7 flex flex-col gap-3.5">
                
                <!-- Stepper (Step 1 Active) -->
                <x-stepper :step="1" />

                <!-- Cart Item Card (Figma 102:2239) -->
                @foreach ($cartItems as $item)
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 rounded-xl object-cover bg-slate-100">
                            <div class="flex-1">
                                <h3 class="text-xs font-bold text-[#191c1d] leading-snug">{{ $item['name'] }}</h3>
                                <p class="text-[11px] text-[#58413b] mt-0.5">{{ $item['variant'] }}</p>
                                <p class="text-[10px] text-teal-700 font-semibold mt-0.5">{{ $item['print_side'] }}</p>
                                <div class="text-sm font-extrabold text-[#f26b45] mt-2">{{ $item['price'] }}</div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('studio') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                                    Edit Desain
                                </a>
                                <span class="text-slate-300">|</span>
                                <a href="{{ route('cart.empty') }}" class="text-xs font-semibold text-red-500 hover:underline">
                                    Hapus
                                </a>
                            </div>

                            <!-- Quantity Counter Controls -->
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                <button type="button" 
                                        @click="if(qty > 1) qty--" 
                                        class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200 active:bg-slate-300">
                                    -
                                </button>
                                <span class="w-8 text-center text-xs font-bold text-[#191c1d]" x-text="qty">1</span>
                                <button type="button" 
                                        @click="qty++" 
                                        class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200 active:bg-slate-300">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Add More Items CTA -->
                <a href="{{ route('catalog') }}" 
                   class="p-3 border-2 border-dashed border-slate-200 rounded-2xl flex items-center justify-center gap-2 text-xs font-bold text-[#f26b45] hover:border-orange-300 transition-colors bg-white/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Produk Lain</span>
                </a>

            </div>

            <!-- RIGHT COLUMN (Mobile Full / Tablet 5 cols): Voucher & Order Summary -->
            <div class="md:col-span-5 flex flex-col gap-3.5 md:sticky md:top-4">
                
                <!-- Voucher Input Form -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <span class="text-xs font-bold text-[#191c1d]">Punya Kode Promo / Kupon?</span>
                    <div class="flex gap-2">
                        <input type="text" 
                               x-model="voucherCode" 
                               placeholder="Contoh: CIPTAHEMAT" 
                               class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-200 focus:border-[#f26b45] outline-none">
                        <button type="button" 
                                @click="voucherApplied = true; alert('Kupon CIPTAHEMAT berhasil digunakan! Diskon Rp10.000')" 
                                class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800">
                            Pakai
                        </button>
                    </div>
                    <div x-show="voucherApplied" class="text-[11px] text-[#047857] font-semibold flex items-center gap-1">
                        ✓ Diskon Rp10.000 diterapkan
                    </div>
                </div>

                <!-- Order Summary Breakdown -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <h4 class="text-xs font-bold text-[#191c1d] pb-2 border-b border-slate-100">Ringkasan Belanja</h4>
                    
                    <div class="flex items-center justify-between text-xs text-[#58413b]">
                        <span>Total Harga (<span x-text="qty">1</span> barang)</span>
                        <span class="font-bold text-[#191c1d]" x-text="formatRupiah(subtotal)">Rp59.000</span>
                    </div>

                    <div x-show="voucherApplied" class="flex items-center justify-between text-xs text-[#047857] font-bold">
                        <span>Potongan Kupon</span>
                        <span>-Rp10.000</span>
                    </div>

                    <hr class="border-slate-100">

                    <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                        <span>Total Belanja</span>
                        <span class="text-base text-[#f26b45]" x-text="formatRupiah(total)">Rp59.000</span>
                    </div>

                    <!-- Tablet Inline Checkout Button -->
                    <div class="hidden md:flex flex-col gap-2 mt-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('checkout.address') }}" 
                           class="w-full h-11 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-sm rounded-xl shadow-md flex items-center justify-center gap-2 transition-all">
                            <span>Lanjut ke Alamat Pengiriman</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- 100% Quality & Security Guarantee Badges -->
                <div class="flex items-center justify-center gap-3 py-2 text-xs font-semibold text-[#58413b] opacity-80">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-teal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Enkripsi 256-Bit</span>
                    </div>
                    <span>•</span>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-teal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Garansi Cetak 100%</span>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Mobile Sticky Bottom Bar (Hidden on Tablet) -->
    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp59.000" 
                           originalTotal="" 
                           discountBadge="1 Barang Terpilih" 
                           btnText="Lanjut Pembelian" 
                           :btnHref="route('checkout.address')" />
        </div>
    @endsection

</x-layouts.app>
