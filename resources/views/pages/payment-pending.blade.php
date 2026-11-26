<x-layouts.app title="Menunggu Pembayaran">

    <x-navbar variant="subpage" title="Menunggu Pembayaran" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 pb-28 md:pb-8"
         x-data="{
             copied: false,
             vaNumber: '8849 2010 3982 1102',
             copyVa() {
                 navigator.clipboard.writeText(this.vaNumber.replace(/\s/g, ''));
                 this.copied = true;
                 setTimeout(() => this.copied = false, 2500);
             }
         }">

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN: Countdown Timer & Virtual Account Card -->
            <div class="flex flex-col gap-4">
                
                <!-- Countdown Timer Banner (Figma 102:3338) -->
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl p-4 text-white shadow-md flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-orange-100 uppercase tracking-wide">Selesaikan Pembayaran Dalam</span>
                        <div class="text-xl font-black mt-0.5 tracking-wider">
                            23:58:45
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Virtual Account Box Card -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-7 rounded bg-white border border-slate-200 flex items-center justify-center font-black text-xs text-[#0e629f]">
                                BCA
                            </div>
                            <span class="text-xs font-bold text-[#191c1d]">BCA Virtual Account</span>
                        </div>
                        <span class="text-[10px] font-bold text-[#047857] bg-emerald-50 px-2 py-0.5 rounded-full">
                            Otomatis
                        </span>
                    </div>

                    <div>
                        <span class="text-[11px] text-slate-500 block">Nomor Virtual Account:</span>
                        <div class="flex items-center justify-between mt-1 bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <span class="font-mono text-base font-black text-[#191c1d] tracking-wider" x-text="vaNumber">
                                8849 2010 3982 1102
                            </span>
                            <button type="button" 
                                    @click="copyVa()" 
                                    class="px-3 py-1 bg-[#f26b45] hover:bg-orange-600 text-white text-xs font-bold rounded-lg transition-all shadow-xs">
                                <span x-text="copied ? 'Tersalin! ✓' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>

                    <div class="pt-1 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Total Pembayaran:</span>
                        <span class="text-lg font-black text-[#f26b45]">Rp55.000</span>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Payment Instructions & Simulation Controls -->
            <div class="flex flex-col gap-4">
                
                <!-- Instruksi Pembayaran Accordion -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3"
                     x-data="{ activeAccordion: 'mybca' }">
                    <h4 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">Petunjuk Pembayaran</h4>
                    
                    <div class="space-y-2 text-xs">
                        <!-- myBCA / BCA Mobile -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="activeAccordion = activeAccordion === 'mybca' ? '' : 'mybca'" 
                                    class="w-full px-3 py-2.5 bg-slate-50 font-bold text-left text-slate-800 flex items-center justify-between">
                                <span>1. Melalui myBCA / BCA Mobile</span>
                                <span x-text="activeAccordion === 'mybca' ? '−' : '+'"></span>
                            </button>
                            <div x-show="activeAccordion === 'mybca'" class="p-3 text-[11px] text-slate-600 space-y-1">
                                <p>1. Buka aplikasi BCA Mobile / myBCA.</p>
                                <p>2. Pilih menu <strong>m-Transfer</strong> → <strong>BCA Virtual Account</strong>.</p>
                                <p>3. Masukkan nomor VA <strong>8849 2010 3982 1102</strong>.</p>
                                <p>4. Pastikan nama tertera <strong>Ciptaloka - Budi Santoso</strong> dan nominal Rp55.000.</p>
                                <p>5. Masukkan PIN dan konfirmasi transaksi.</p>
                            </div>
                        </div>

                        <!-- ATM BCA -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="activeAccordion = activeAccordion === 'atm' ? '' : 'atm'" 
                                    class="w-full px-3 py-2.5 bg-slate-50 font-bold text-left text-slate-800 flex items-center justify-between">
                                <span>2. Melalui ATM BCA</span>
                                <span x-text="activeAccordion === 'atm' ? '−' : '+'"></span>
                            </button>
                            <div x-show="activeAccordion === 'atm'" class="p-3 text-[11px] text-slate-600 space-y-1">
                                <p>1. Masukkan kartu ATM dan PIN BCA Anda.</p>
                                <p>2. Pilih Transaksi Lainnya → Transfer → Ke Rek BCA Virtual Account.</p>
                                <p>3. Masukkan nomor VA dan selesaikan transaksi.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Simulation Action Links -->
                <div class="flex flex-col gap-2 pt-1">
                    <a href="{{ route('payment.success') }}" 
                       class="h-11 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all">
                        <span>[Simulasi Prototype] Tandai Pembayaran Berhasil</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </a>

                    <a href="{{ route('payment.failed') }}" 
                       class="h-10 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl flex items-center justify-center transition-colors">
                        [Simulasi Prototype] Simulasi Pembayaran Gagal
                    </a>
                </div>

            </div>

        </div>

    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('order.tracking', ['id' => 'CPT-2026-001']) }}" class="flex-1 h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md shadow-orange-500/20">
                Cek Status Pesanan
            </a>
        </div>
    @endsection

</x-layouts.app>
