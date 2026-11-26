<x-layouts.app title="Cek Status Pesanan">

    <x-navbar variant="subpage" title="Lacak Pesanan" :backUrl="route('home')" />

    <div class="px-4 py-6 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             orderNumber: '',
             emailOrPhone: '',
             handleSubmit() {
                 if(this.orderNumber.trim() !== '') {
                     window.location.href = '{{ route('order.tracking') }}/' + encodeURIComponent(this.orderNumber.trim());
                 }
             }
         }">

        <!-- Header Card (Figma 102:3767) -->
        <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-2xl shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-400">Tracking Real-Time</span>
            <h1 class="text-lg font-black mt-1">Pantau Produksi & Pengiriman</h1>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                Ketahui status cetak DTF, sablon, quality control pabrik, dan posisi kurir hanya dengan memasukkan ID Pesanan.
            </p>
        </div>

        <!-- Form Pencarian Pesanan -->
        <form @submit.prevent="handleSubmit()" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Pesanan / ID Order:</label>
                <div class="relative flex items-center">
                    <span class="absolute left-3 text-slate-400 font-mono text-xs font-bold">#</span>
                    <input type="text" 
                           x-model="orderNumber" 
                           placeholder="CPT-2026-001" 
                           required 
                           class="w-full h-11 pl-7 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold uppercase outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Contoh: CPT-2026-001 (cek email konfirmasi order)</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Email atau No. WhatsApp Pemesan:</label>
                <input type="text" 
                       x-model="emailOrPhone" 
                       placeholder="budi.santoso@email.com / 0812..." 
                       required 
                       class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
            </div>

            <button type="submit" 
                    class="w-full h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Lacak Pesanan Saya</span>
            </button>
        </form>

        <!-- Quick Demo Links -->
        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80 text-xs">
            <span class="font-bold text-slate-700 block mb-1">Coba Demo Cepat:</span>
            <a href="{{ route('order.tracking', ['id' => 'CPT-2026-001']) }}" class="text-blue-600 hover:underline flex items-center gap-1 font-semibold">
                <span>→ Lihat Pelacakan Live untuk #CPT-2026-001</span>
            </a>
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="home" />
    @endsection

</x-layouts.app>
