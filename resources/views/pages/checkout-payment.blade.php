<x-layouts.app title="Metode Pembayaran & Tukar Poin">

    <!-- Top Navigation Bar (Figma 102:267) -->
    <x-navbar variant="subpage" 
              title="Metode Pembayaran" 
              :backUrl="route('checkout.shipping')" 
              :helpUrl="route('support.contact')" />

    <div class="px-4 py-3 flex-1 pb-24 md:pb-8"
         x-data="{
             selectedPayment: 'bca_va',
             showCodModal: false,
             vaAccordionOpen: true,
             get subtotal() { return 59000; },
             get shippingCost() { return 15000; },
             get insurance() { return 1000; },
             get pointsDiscountAmount() { return this.pointsApplied ? 20000 : 0; },
             get totalBill() { return (this.subtotal + this.shippingCost + this.insurance) - this.pointsDiscountAmount; },
             formatRupiah(num) {
                 return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
             }
         }">

        <!-- Responsive Grid Wrapper: 1 Column on Mobile, 2 Columns on Tablet (7/5 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN (Mobile Full / Tablet 7 cols): Process, Points & Payment Options -->
            <div class="md:col-span-7 flex flex-col gap-3.5">
                
                <!-- 1. Standardized 4-Step Checkout Stepper (Figma 102:9 - 102:11) -->
                <x-stepper :step="4" />

                <!-- 2. Loyalty Points Redemption Banner (Feature Showcase) (Figma 102:40) -->
                <div class="relative overflow-hidden rounded-2xl p-4 shadow-sm border border-orange-100 transition-all"
                     style="background: linear-gradient(148.66deg, rgb(255, 219, 209) 0%, rgb(255, 255, 255) 55%, rgb(243, 244, 245) 100%);">
                    
                    <!-- Sparkle SVGs decorative background (Figma 102:56) -->
                    <div class="absolute -right-3 -bottom-3 w-20 h-20 opacity-30 pointer-events-none text-[#f26b45]">
                        <svg viewBox="0 0 80 80" fill="currentColor">
                            <path d="M40 0L46 28L74 40L46 52L40 80L34 52L6 40L34 28L40 0Z" />
                        </svg>
                    </div>

                    <!-- Header Info: Poin Cipta Anda -->
                    <div class="flex items-center gap-2.5 mb-3 relative z-10">
                        <div class="w-8 h-8 rounded-full bg-amber-400/20 shadow-inner flex items-center justify-center text-amber-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-bold text-[#191c1d] tracking-tight">Poin Cipta Anda</h2>
                                <span class="px-2 py-0.5 rounded-full bg-amber-500/15 text-[#92400e] text-[10px] font-extrabold uppercase tracking-wide">
                                    PROMO
                                </span>
                            </div>
                            <p class="text-xs text-[#58413b]">
                                Tersedia <strong class="text-[#191c1d] font-semibold" x-text="loyaltyPoints.toLocaleString('id-ID') + ' Poin'">2.450 Poin</strong> 
                                <span class="text-slate-500">(Setara Rp24.500)</span>
                            </p>
                        </div>
                    </div>

                    <!-- Active Toggle Switch Box (Figma 102:58) -->
                    <div class="bg-white rounded-xl p-3.5 shadow-sm border border-slate-100 relative z-10 transition-all">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-sm font-bold text-[#191c1d]">Gunakan 2.000 Poin Cipta</span>
                                    <span class="px-2 py-0.5 rounded bg-[#ecfdf5] text-[#047857] text-[11px] font-bold" x-show="pointsApplied">
                                        -Rp20.000
                                    </span>
                                </div>
                                <p class="text-xs text-[#58413b] leading-relaxed mb-2">
                                    Potongan instan diaplikasikan ke pesanan Anda
                                </p>
                                <div class="flex items-center gap-1.5 text-[11px] text-[#58413b]">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Sisa saldo setelah checkout:</span>
                                    <strong class="text-[#191c1d] font-black" x-text="pointsApplied ? '450 Poin' : '2.450 Poin'">450 Poin</strong>
                                </div>
                            </div>

                            <!-- Stylized Toggle ON/OFF Switch (Figma 102:76) -->
                            <button type="button" 
                                    @click="togglePoints()" 
                                    class="relative inline-flex h-6 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="pointsApplied ? 'bg-[#f26b45]' : 'bg-slate-300'"
                                    role="switch" 
                                    :aria-checked="pointsApplied">
                                <span class="sr-only">Tukar Poin Cipta</span>
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                      :class="pointsApplied ? 'translate-x-6' : 'translate-x-0'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 3. Section - Interactive Payment Method Selection (Figma 102:80) -->
                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#191c1d] tracking-tight">Pilih Cara Pembayaran</h3>
                        <div class="flex items-center gap-1 text-[11px] font-semibold text-[#006972]">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Otomatis & Aman</span>
                        </div>
                    </div>

                    <!-- Group 1: Virtual Account Accordion (Figma 102:88) -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-100 transition-all">
                        <div @click="vaAccordionOpen = !vaAccordionOpen" 
                             class="bg-[#f3f4f5] px-3.5 py-3 flex items-center justify-between cursor-pointer select-none">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-slate-200/80 flex items-center justify-center text-slate-700">
                                    <svg class="w-4 h-4 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-[#191c1d]">Transfer Virtual Account (Verifikasi Otomatis)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-[#ffdbd1] text-[#3b0900] text-[11px] font-semibold">
                                    Favorit
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform" 
                                     :class="vaAccordionOpen ? 'rotate-180' : ''" 
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- VA Options List -->
                        <div x-show="vaAccordionOpen" class="p-3 flex flex-col gap-2">
                            <!-- Option 1: BCA Virtual Account (Selected / Recommended) (Figma 102:98) -->
                            <label class="flex items-center justify-between p-3 rounded-xl border-2 cursor-pointer transition-all"
                                   :class="selectedPayment === 'bca_va' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-7 rounded bg-white border border-slate-200 flex items-center justify-center font-black text-xs text-[#0e629f] shadow-xs">
                                        BCA
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs font-bold text-[#191c1d]">BCA Virtual Account</span>
                                            <span class="px-1.5 py-0.2 rounded-full bg-[#f26b45] text-white text-[9px] font-bold">
                                                Utama
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-[#58413b]">Bebas biaya admin dengan myBCA / KlikBCA</p>
                                    </div>
                                </div>
                                <input type="radio" 
                                       name="payment_method" 
                                       value="bca_va" 
                                       x-model="selectedPayment" 
                                       class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                            </label>

                            <!-- Option 2: Mandiri Virtual Account (Figma 102:112) -->
                            <label class="flex items-center justify-between p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="selectedPayment === 'mandiri_va' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-7 rounded bg-[#edeeef] flex items-center justify-center font-bold text-[10px] text-[#b45309]">
                                        MANDIRI
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-[#191c1d]">Mandiri Virtual Account</span>
                                        <p class="text-[11px] text-[#58413b]">Bayar via Livin' by Mandiri</p>
                                    </div>
                                </div>
                                <input type="radio" 
                                       name="payment_method" 
                                       value="mandiri_va" 
                                       x-model="selectedPayment" 
                                       class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                            </label>

                            <!-- Option 3: BNI Virtual Account (Figma 102:122) -->
                            <label class="flex items-center justify-between p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="selectedPayment === 'bni_va' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-7 rounded bg-[#edeeef] flex items-center justify-center font-bold text-[10px] text-[#047857]">
                                        BNI
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-[#191c1d]">BNI Virtual Account</span>
                                        <p class="text-[11px] text-[#58413b]">BNI Mobile Banking / ATM</p>
                                    </div>
                                </div>
                                <input type="radio" 
                                       name="payment_method" 
                                       value="bni_va" 
                                       x-model="selectedPayment" 
                                       class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                            </label>

                            <!-- Option 4: BRI Virtual Account (BRIVA) (Figma 102:132) -->
                            <label class="flex items-center justify-between p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="selectedPayment === 'bri_va' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-7 rounded bg-[#edeeef] flex items-center justify-center font-bold text-[10px] text-[#1d4ed8]">
                                        BRIVA
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-[#191c1d]">BRI Virtual Account (BRIVA)</span>
                                        <p class="text-[11px] text-[#58413b]">Bayar via BRImo secara instan</p>
                                    </div>
                                </div>
                                <input type="radio" 
                                       name="payment_method" 
                                       value="bri_va" 
                                       x-model="selectedPayment" 
                                       class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                            </label>
                        </div>
                    </div>

                    <!-- Group 2: Instant QRIS & E-Wallet (Figma 102:142) -->
                    <label class="bg-white rounded-xl p-3.5 shadow-sm border cursor-pointer flex items-center justify-between transition-all"
                           :class="selectedPayment === 'qris' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-9 rounded-lg bg-[#edeeef] flex items-center justify-center text-slate-800">
                                <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-bold text-[#191c1d]">QRIS (Semua E-Wallet)</span>
                                    <span class="px-1.5 py-0.2 rounded bg-[#d1fae5] text-[#065f46] text-[10px] font-bold">
                                        Instan
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#58413b]">GoPay, OVO, ShopeePay, DANA & BCA QR</p>
                            </div>
                        </div>
                        <input type="radio" 
                               name="payment_method" 
                               value="qris" 
                               x-model="selectedPayment" 
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </label>

                    <!-- Group 3: Kartu Kredit / Debit Online (Figma 102:157) -->
                    <label class="bg-white rounded-xl p-3.5 shadow-sm border cursor-pointer flex items-center justify-between transition-all"
                           :class="selectedPayment === 'cc' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-9 rounded-lg bg-[#edeeef] flex items-center justify-center text-slate-800">
                                <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-[#191c1d]">Kartu Kredit / Debit Online</span>
                                <p class="text-[11px] text-[#58413b]">Visa, Mastercard, JCB (3D Secure)</p>
                            </div>
                        </div>
                        <input type="radio" 
                               name="payment_method" 
                               value="cc" 
                               x-model="selectedPayment" 
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </label>

                    <!-- Group 4: Minimarket (Figma 102:169) -->
                    <label class="bg-white rounded-xl p-3.5 shadow-sm border cursor-pointer flex items-center justify-between transition-all"
                           :class="selectedPayment === 'minimarket' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-9 rounded-lg bg-[#edeeef] flex items-center justify-center text-slate-800">
                                <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-[#191c1d]">Minimarket Terdekat</span>
                                <p class="text-[11px] text-[#58413b]">Indomaret, Alfamart, Alfamidi</p>
                            </div>
                        </div>
                        <input type="radio" 
                               name="payment_method" 
                               value="minimarket" 
                               x-model="selectedPayment" 
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </label>
                </div>

                <!-- 4. Section - Custom Print Transparency & COD Explanation Note (Figma 102:181) -->
                <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-3.5 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d] tracking-wide mb-1 flex items-center gap-1.5">
                            <span>Mengapa Tidak Ada Layanan COD?</span>
                            <button type="button" @click="showCodModal = true" class="text-blue-600 underline font-normal text-[11px]">
                                Pelajari
                            </button>
                        </h4>
                        <p class="text-xs text-[#58413b] leading-relaxed">
                            Produk Anda dibuat eksklusif <strong class="font-semibold text-[#191c1d]">on-demand (kustom)</strong> segera setelah pembayaran berhasil diverifikasi sistem Ciptaloka demi jaminan akurasi cetak kualitas pabrik.
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (Mobile Full / Tablet 5 cols): Billing Breakdown, Security & Tablet Dock -->
            <div class="md:col-span-5 flex flex-col gap-3.5 md:sticky md:top-4">
                
                <!-- 5. Section - Detailed Order & Billing Breakdown Card (Figma 102:192) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h4 class="text-sm font-bold text-[#191c1d]">Rincian Pembayaran</h4>
                        <span class="text-xs text-[#58413b]">1 Barang (0.3 kg)</span>
                    </div>

                    <!-- Breakdown rows -->
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#58413b]">Subtotal Produk (Kaos RedMango)</span>
                        <span class="font-medium text-[#191c1d]">Rp59.000</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#58413b]">Biaya Pengiriman (JNE Reguler 1-2 hari)</span>
                        <span class="font-medium text-[#191c1d]">Rp15.000</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-1 text-[#58413b]">
                            <span>Asuransi Pengiriman</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="font-medium text-[#191c1d]">Rp1.000</span>
                    </div>

                    <!-- Loyalty Points Discount Row (Figma 102:216) -->
                    <div x-show="pointsApplied" 
                         x-transition
                         class="bg-[#ecfdf5] rounded-xl px-3 py-2 flex items-center justify-between text-xs text-[#065f46] font-semibold border border-emerald-100">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#047857]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span>Tukar 2.000 Poin Cipta</span>
                        </div>
                        <span class="font-bold text-[#047857]">-Rp20.000</span>
                    </div>

                    <hr class="border-slate-100 my-1">

                    <!-- Total Bill Clean (Figma 102:225) -->
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-bold text-[#191c1d]">Total Tagihan Bersih</div>
                            <span class="text-[11px] text-[#58413b]">Termasuk PPN 11%</span>
                        </div>
                        <div class="text-right">
                            <div class="line-through text-xs text-slate-400" x-show="pointsApplied">Rp75.000</div>
                            <div class="text-xl font-black text-[#f26b45]" x-text="formatRupiah(totalBill)">
                                Rp55.000
                            </div>
                        </div>
                    </div>

                    <!-- Tablet Integrated Action CTA Button (Hidden on Mobile, Visible on Tablet) -->
                    <div class="hidden md:flex flex-col gap-2 mt-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('payment.pending') }}" 
                           class="w-full h-11 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-sm rounded-xl shadow-md flex items-center justify-center gap-2 transition-all">
                            <span>Bayar Sekarang</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                        <p class="text-[10px] text-center text-slate-400">Verifikasi instan 24 jam otomatis</p>
                    </div>
                </div>

                <!-- 6. Guarantee Badges (Figma 102:236) -->
                <div class="flex items-center justify-center gap-3 py-2 text-xs font-semibold text-[#58413b] opacity-85 bg-white/70 rounded-xl border border-slate-100">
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

        <!-- COD Info Modal -->
        <x-modal name="showCodModal" title="Kebijakan Pembayaran On-Demand">
            <div class="space-y-3 text-xs text-[#58413b]">
                <p>
                    Setiap barang pesanan di <strong>Ciptaloka</strong> dikerjakan secara eksklusif menggunakan mesin cetak digital printing industri beresolusi tinggi (300 DPI) khusus sesuai desain Anda.
                </p>
                <p>
                    Karena sifat produk yang unik dan tidak dapat dijual kembali kepada pelanggan lain, seluruh proses produksi membutuhkan konfirmasi pembayaran lunas terlebih dahulu.
                </p>
                <div class="p-3 bg-orange-50 rounded-xl text-orange-950 font-medium">
                    🛡️ Kami memberikan <strong>Garansi Cetak Ulang atau Uang Kembali 100%</strong> jika produk cacat cetak, salah ukuran, atau tidak sesuai spesifikasi pesanan Anda.
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" @click="showCodModal = false" class="px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-lg">
                    Saya Mengerti
                </button>
            </div>
        </x-modal>

    </div>

    <!-- Aside - Sticky Bottom Checkout Action Dock (Mobile Only) (Figma 102:249) -->
    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp55.000" 
                           originalTotal="Rp75.000" 
                           discountBadge="Hemat Rp20.000 dengan Poin" 
                           btnText="Bayar Sekarang" 
                           :btnHref="route('payment.pending')" />
        </div>
    @endsection

</x-layouts.app>
