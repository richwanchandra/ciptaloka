<x-layouts.app title="Notifikasi">

    <x-navbar variant="subpage" title="Notifikasi" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-3 pb-28"
         x-data="{ filter: 'semua' }">

        <!-- Notification Filter Chips (Figma 167:6863) -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
            <button @click="filter = 'semua'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'semua' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Semua
            </button>
            <button @click="filter = 'pesanan'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'pesanan' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Pesanan
            </button>
            <button @click="filter = 'promo'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'promo' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Promo & Poin
            </button>
        </div>

        <!-- Notifications List (Figma 167:6864) -->
        <div class="space-y-2.5">
            @foreach ($notifications as $notif)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-start gap-3 transition-all hover:border-orange-200 {{ $notif['unread'] ? 'bg-orange-50/20' : '' }}">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 {{ $notif['type'] === 'payment' ? 'bg-emerald-100 text-emerald-600' : ($notif['type'] === 'order' ? 'bg-blue-100 text-blue-600' : 'bg-amber-100 text-amber-600') }}">
                        @if($notif['type'] === 'payment')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        @elseif($notif['type'] === 'order')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                            </svg>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-[#191c1d]">{{ $notif['title'] }}</h4>
                            <span class="text-[10px] text-slate-400">{{ $notif['time'] }}</span>
                        </div>
                        <p class="text-[11px] text-[#58413b] mt-0.5 leading-relaxed">{{ $notif['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
