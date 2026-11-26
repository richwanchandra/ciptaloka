<x-layouts.app title="Akun Saya & Dashboard">

    <x-navbar variant="subpage" title="Akun Saya" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <!-- User Profile Card (Figma 102:533) -->
        <div class="bg-gradient-to-r from-slate-900 to-[#191c1d] rounded-2xl p-4 text-white shadow-md flex items-center gap-3.5">
            <div class="w-14 h-14 rounded-full bg-[#f26b45] text-white text-xl font-black flex items-center justify-center ring-4 ring-orange-500/30">
                {{ $user['avatar'] }}
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold">{{ $user['name'] }}</h2>
                    <span class="px-2 py-0.5 rounded-full bg-orange-500/20 text-orange-300 text-[10px] font-bold">
                        {{ $user['tier'] }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">{{ $user['email'] }}</p>
                <div class="flex items-center gap-3 mt-2 text-xs">
                    <span class="text-slate-300">Total Pesanan: <strong>{{ $user['orders_count'] }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Loyalty Poin Cipta Banner Card (Figma 102:927) -->
        <a href="{{ route('points.info') }}" 
           class="bg-gradient-to-r from-amber-500/10 via-orange-500/15 to-amber-500/10 border border-amber-200/80 rounded-2xl p-4 flex items-center justify-between hover:shadow-md transition-all group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-black text-sm shadow-sm group-hover:scale-105 transition-transform">
                    ★
                </div>
                <div>
                    <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider block">Saldo Poin Cipta</span>
                    <div class="text-base font-black text-[#191c1d]">
                        {{ number_format($user['points'], 0, ',', '.') }} Poin
                        <span class="text-xs font-semibold text-slate-500">({{ $user['points_value'] }})</span>
                    </div>
                </div>
            </div>
            <span class="text-xs font-bold text-[#f26b45] flex items-center gap-1">
                Tukar
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        </a>

        <!-- Menu Group: Pesanan & Transaksi -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-1">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pesanan & Transaksi</h4>
            
            <a href="{{ route('account.orders') }}" class="flex items-center justify-between py-2.5 text-xs text-[#191c1d] hover:text-[#f26b45] transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Riwayat Pesanan Saya</span>
                </div>
                <span class="text-slate-400">›</span>
            </a>

            <a href="{{ route('order.check') }}" class="flex items-center justify-between py-2.5 text-xs text-[#191c1d] hover:text-[#f26b45] transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Cek Status Order Publik</span>
                </div>
                <span class="text-slate-400">›</span>
            </a>

            <a href="{{ route('notifications') }}" class="flex items-center justify-between py-2.5 text-xs text-[#191c1d] hover:text-[#f26b45] transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span>Notifikasi & Update Promo</span>
                </div>
                <span class="px-1.5 py-0.2 rounded-full bg-[#f26b45] text-white text-[10px] font-bold">2</span>
            </a>
        </div>

        <!-- Menu Group: Bantuan & Komplain -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-1">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Purnajual & Dukungan</h4>
            
            <a href="{{ route('support.complaint') }}" class="flex items-center justify-between py-2.5 text-xs text-[#191c1d] hover:text-[#f26b45] transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Pusat Komplain & Garansi Retur</span>
                </div>
                <span class="text-slate-400">›</span>
            </a>

            <a href="{{ route('support.contact') }}" class="flex items-center justify-between py-2.5 text-xs text-[#191c1d] hover:text-[#f26b45] transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>Hubungi CS WhatsApp</span>
                </div>
                <span class="text-slate-400">›</span>
            </a>
        </div>

        <!-- Creator Portal Link -->
        <a href="{{ route('auth.register') }}" 
           class="p-4 rounded-2xl bg-gradient-to-r from-purple-900 to-indigo-900 text-white flex items-center justify-between shadow-md">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-300">Portal Kreator</span>
                <h4 class="text-xs font-bold mt-0.5">Mulai Jualan Desain Custom</h4>
                <p class="text-[11px] text-purple-200 mt-0.5">Buka toko tanpa modal & stok barang.</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-white text-purple-900 font-bold text-xs shadow-xs">
                Daftar
            </span>
        </a>

        <!-- Logout Action -->
        <a href="{{ route('auth.login') }}" 
           class="h-11 rounded-xl border border-red-200 text-red-600 font-bold text-xs flex items-center justify-center hover:bg-red-50 transition-colors">
            Keluar Akun
        </a>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
