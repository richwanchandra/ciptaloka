<x-layouts.app title="Pusat Komplain & Garansi Retur">

    <x-navbar variant="subpage" title="Komplain & Retur" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <!-- Garansi Banner (Figma 102:1076) -->
        <div class="bg-gradient-to-r from-teal-900 to-slate-900 rounded-2xl p-4 text-white shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-300">Garansi Pabrik 100%</span>
            <h1 class="text-base font-black mt-1">Jaminan Kualitas Cetak & Sablon</h1>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                Salah cetak, jahitan rusak, atau ukuran tidak sesuai pesanan? Kami siap ganti barang baru atau refund 100% tanpa ribet.
            </p>
        </div>

        <!-- 3 Syarat Garansi Retur -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5 text-xs text-[#58413b]">
            <h3 class="font-bold text-[#191c1d]">Syarat Klaim Garansi:</h3>
            
            <div class="flex items-start gap-2.5 p-2 rounded-xl bg-slate-50">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 font-bold flex items-center justify-center shrink-0 text-[10px]">1</span>
                <p>Maksimal pengajuan komplain <strong>3x24 jam</strong> sejak paket diterima kurir.</p>
            </div>

            <div class="flex items-start gap-2.5 p-2 rounded-xl bg-slate-50">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 font-bold flex items-center justify-center shrink-0 text-[10px]">2</span>
                <p>Sertakan foto bukti kerusakan / cacat sablon serta nomor pesanan Anda.</p>
            </div>

            <div class="flex items-start gap-2.5 p-2 rounded-xl bg-slate-50">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 font-bold flex items-center justify-center shrink-0 text-[10px]">3</span>
                <p>Produk belum dicuci atau digunakan secara aktif di luar testing.</p>
            </div>
        </div>

        <!-- Action Links -->
        <div class="flex flex-col gap-2 mt-2">
            <a href="{{ route('support.complaint.create') }}" 
               class="h-12 bg-[#ba1a1a] hover:bg-red-700 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md shadow-red-500/20 transition-all">
                <span>Ajukan Komplain Pesanan</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>

            <a href="{{ route('support.return.status', ['ticket' => 'TKT-8849201']) }}" 
               class="h-11 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs rounded-xl flex items-center justify-center transition-colors">
                Cek Status Tiket Retur Aktif
            </a>
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
