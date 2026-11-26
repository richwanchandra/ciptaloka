<x-layouts.app title="Pembayaran Berhasil">

    <x-navbar variant="subpage" title="Status Transaksi" :backUrl="route('home')" />

    <div class="px-6 py-8 flex-1 flex flex-col items-center justify-center text-center gap-4 pb-28">

        <!-- Success Animated Check Icon (Figma 167:6769) -->
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
            <svg class="w-10 h-10 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider">
                Verifikasi Berhasil
            </span>
            <h1 class="text-xl font-black text-[#191c1d] mt-2">
                Pembayaran Diterima!
            </h1>
            <p class="text-xs text-[#58413b] mt-1 max-w-xs">
                Terima kasih! Pesanan kustom Anda <strong class="text-[#191c1d]">#CPT-2026-001</strong> telah diverifikasi dan langsung diteruskan ke antrean sablon cetak.
            </p>
        </div>

        <!-- Detail Transaksi Singkat Card -->
        <div class="w-full bg-white rounded-2xl p-4 shadow-sm border border-slate-100 text-left space-y-2 text-xs">
            <div class="flex items-center justify-between py-1 border-b border-slate-100">
                <span class="text-slate-500">Nomor Pesanan</span>
                <strong class="font-mono text-[#191c1d]">#CPT-2026-001</strong>
            </div>
            <div class="flex items-center justify-between py-1 border-b border-slate-100">
                <span class="text-slate-500">Metode Bayar</span>
                <span class="font-bold text-[#191c1d]">BCA Virtual Account</span>
            </div>
            <div class="flex items-center justify-between py-1 border-b border-slate-100">
                <span class="text-slate-500">Total Dibayar</span>
                <span class="font-black text-[#f26b45] text-sm">Rp55.000</span>
            </div>
            <div class="flex items-center justify-between pt-1">
                <span class="text-slate-500">Estimasi Selesai Produksi</span>
                <span class="font-semibold text-emerald-700">Besok, 16:00 WIB</span>
            </div>
        </div>

        <!-- Langkah Berikutnya (Figma 167:6776) -->
        <div class="w-full bg-slate-50 rounded-2xl p-4 text-left border border-slate-200/80">
            <h4 class="text-xs font-bold text-[#191c1d] mb-1">Langkah Berikutnya:</h4>
            <p class="text-[11px] text-[#58413b] leading-relaxed">
                Tim produksi Ciptaloka sedang menyiapkan bahan kain katun dan kalibrasi tinta DTF. Kamu bisa memantau timeline pesanan secara real-time.
            </p>
        </div>

        <!-- CTAs -->
        <div class="w-full flex flex-col gap-2 mt-2">
            <a href="{{ route('order.tracking', ['id' => 'CPT-2026-001']) }}" 
               class="h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md shadow-orange-500/25 transition-all">
                <span>Lacak Status Pesanan</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>

            <a href="{{ route('home') }}" 
               class="h-11 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs rounded-xl flex items-center justify-center transition-colors">
                Kembali ke Beranda
            </a>
        </div>

    </div>

</x-layouts.app>
