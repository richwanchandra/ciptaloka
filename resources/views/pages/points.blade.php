<x-layouts.app title="Loyalty Poin Ciptaloka">

    <x-navbar variant="subpage" title="Poin Cipta Anda" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <!-- Points Balance Card (Figma 102:927) -->
        <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-[#f26b45] rounded-2xl p-5 text-white shadow-lg shadow-orange-500/20 flex flex-col gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-100">Total Saldo Poin</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black">{{ number_format($points, 0, ',', '.') }}</span>
                <span class="text-sm font-bold text-amber-100">Poin</span>
            </div>
            <p class="text-xs text-orange-100">
                Nilai tukar langsung: <strong>{{ $rupiahValue }}</strong> potongan belanja.
            </p>
        </div>

        <!-- Cara Mendapatkan & Menukarkan Poin -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
            <h3 class="text-sm font-bold text-[#191c1d]">Cara Menukar Poin di Checkout</h3>
            
            <div class="space-y-2.5 text-xs text-[#58413b]">
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-orange-100 text-[#f26b45] font-bold flex items-center justify-center shrink-0 text-[10px]">1</span>
                    <p>Pilih produk favoritmu dan lanjutkan proses pemesanan hingga halaman <strong>Metode Pembayaran</strong>.</p>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-orange-100 text-[#f26b45] font-bold flex items-center justify-center shrink-0 text-[10px]">2</span>
                    <p>Aktifkan toggle switch <strong>"Gunakan Poin Cipta"</strong> di bagian atas pilihan cara bayar.</p>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-orange-100 text-[#f26b45] font-bold flex items-center justify-center shrink-0 text-[10px]">3</span>
                    <p>Potongan belanja akan otomatis memotong total tagihan bersih pesanan secara instan.</p>
                </div>
            </div>
        </div>

        @if(isset($redemptions) && $redemptions->isNotEmpty())
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5 text-xs">
            <h3 class="text-sm font-bold text-[#191c1d]">Riwayat Pemakaian Poin</h3>
            @foreach($redemptions as $ord)
            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                <div>
                    <div class="font-mono font-bold text-[#191c1d]">#{{ $ord->order_number }}</div>
                    <div class="text-[11px] text-slate-400">{{ $ord->created_at->format('d M Y') }}</div>
                </div>
                <span class="font-bold text-red-500">−{{ number_format($ord->points_redeemed, 0, ',', '.') }} Poin</span>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Action Button -->
        <a href="{{ route('checkout.payment') }}" 
           class="h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md shadow-orange-500/25 transition-all">
            <span>Coba Tukar Poin di Checkout</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
