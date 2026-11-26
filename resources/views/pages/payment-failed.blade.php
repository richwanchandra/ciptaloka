<x-layouts.app title="Pembayaran Belum Berhasil">

    <x-navbar variant="subpage" title="Status Pembayaran" :backUrl="route('home')" />

    <div class="px-6 py-8 flex-1 flex flex-col items-center justify-center text-center gap-4 pb-28">

        <!-- Failed Icon (Figma 167:6782) -->
        <div class="w-20 h-20 rounded-full bg-red-100 text-red-600 flex items-center justify-center shadow-lg shadow-red-500/20">
            <svg class="w-10 h-10 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        <div>
            <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-extrabold uppercase tracking-wider">
                Transaksi Tertunda / Gagal
            </span>
            <h1 class="text-xl font-black text-[#191c1d] mt-2">
                Pembayaran Belum Berhasil
            </h1>
            <p class="text-xs text-[#58413b] mt-1 max-w-xs">
                Waktu batas pembayaran telah habis atau transaksi ditolak oleh bank penyedia. Jangan khawatir, pesananmu masih tersimpan di akun.
            </p>
        </div>

        <!-- Opsi Tindakan (Figma 167:6789) -->
        <div class="w-full bg-white rounded-2xl p-4 shadow-sm border border-slate-100 text-left space-y-2.5 text-xs">
            <h4 class="font-bold text-[#191c1d]">Tindakan yang Dapat Dilakukan:</h4>
            
            <div class="flex items-center gap-2 p-2 rounded-lg bg-orange-50/50 text-[#a93715]">
                <span class="w-5 h-5 rounded-full bg-orange-200 text-[#a93715] flex items-center justify-center font-bold text-[10px]">1</span>
                <span>Coba bayar kembali menggunakan metode yang sama</span>
            </div>

            <div class="flex items-center gap-2 p-2 rounded-lg bg-slate-50 text-slate-700">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-[10px]">2</span>
                <span>Ganti metode pembayaran dengan QRIS / E-Wallet</span>
            </div>

            <div class="flex items-center gap-2 p-2 rounded-lg bg-slate-50 text-slate-700">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-[10px]">3</span>
                <span>Hubungi tim customer support jika saldo terpotong</span>
            </div>
        </div>

        <!-- Action Buttons (Figma 167:6794) -->
        <div class="w-full flex flex-col gap-2 mt-2">
            <a href="{{ route('checkout.payment') }}" 
               class="h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md shadow-orange-500/25 transition-all">
                <span>Coba Bayar Lagi</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </a>

            <a href="{{ route('support.contact') }}" 
               class="h-11 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs rounded-xl flex items-center justify-center transition-colors">
                Hubungi Customer Care
            </a>
        </div>

    </div>

</x-layouts.app>
