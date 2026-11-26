<x-layouts.app title="Keranjang Kosong">

    <x-navbar variant="subpage" title="Keranjang Belanja" :backUrl="route('home')" />

    <div class="px-6 py-12 flex-1 flex flex-col items-center justify-center text-center gap-4">
        <!-- Empty Cart Illustration (Figma 102:1361) -->
        <div class="w-32 h-32 rounded-full bg-orange-100/60 flex items-center justify-center text-[#f26b45] mb-2 shadow-inner">
            <svg class="w-16 h-16 stroke-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </div>

        <div>
            <h2 class="text-lg font-black text-[#191c1d]">Wah, keranjangmu masih kosong!</h2>
            <p class="text-xs text-[#58413b] mt-1 max-w-xs leading-relaxed">
                Belum ada produk kustom yang kamu simpan. Yuk mulai pilih produk atau buat desain unikmu sekarang.
            </p>
        </div>

        <div class="flex flex-col gap-2 w-full max-w-xs mt-3">
            <a href="{{ route('catalog') }}" 
               class="h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md shadow-orange-500/20 transition-all">
                <span>Mulai Belanja</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>

            <a href="{{ route('home') }}" 
               class="h-12 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs rounded-xl flex items-center justify-center transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </div>

    @section('bottom-bar')
        <x-bottom-nav active="home" />
    @endsection

</x-layouts.app>
