<x-layouts.app title="Cek Status Pesanan">

    <x-navbar variant="subpage" title="Lacak Pesanan" :backUrl="route('home')" />

    <div class="px-4 py-6 flex-1 flex flex-col gap-4 pb-28">

        <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-2xl shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-400">Tracking Real-Time</span>
            <h1 class="text-lg font-black mt-1">Pantau Produksi &amp; Pengiriman</h1>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                Masukkan ID Pesanan untuk melihat status verifikasi pembayaran, produksi sablon, dan nomor resi pengiriman.
            </p>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('order.check') }}" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Pesanan / ID Order:</label>
                <div class="relative flex items-center">
                    <span class="absolute left-3 text-slate-400 font-mono text-xs font-bold">#</span>
                    <input type="text"
                           name="order_number"
                           value="{{ old('order_number') }}"
                           placeholder="{{ $latestOrder?->order_number ?? 'CPT-2026-001' }}"
                           required
                           class="w-full h-11 pl-7 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold uppercase outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>
            </div>

            <button type="submit"
                    class="w-full h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Lacak Pesanan Saya</span>
            </button>
        </form>

        @if($latestOrder)
        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80 text-xs">
            <span class="font-bold text-slate-700 block mb-1">Pesanan Terbaru di Database:</span>
            <a href="{{ route('order.tracking', ['id' => $latestOrder->order_number]) }}" class="text-blue-600 hover:underline flex items-center gap-1 font-semibold">
                <span>→ Lihat Pelacakan Live untuk #{{ $latestOrder->order_number }}</span>
            </a>
        </div>
        @endif

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="home" />
    @endsection

</x-layouts.app>
