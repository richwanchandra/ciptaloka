<x-layouts.app title="Notifikasi">

    <x-navbar variant="subpage" title="Notifikasi" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-3 pb-28"
         x-data="{ filter: 'semua' }">

        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
            <button type="button" @click="filter = 'semua'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'semua' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Semua
            </button>
            <button type="button" @click="filter = 'order'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'order' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Pesanan
            </button>
            <button type="button" @click="filter = 'support'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all"
                    :class="filter === 'support' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Komplain &amp; Retur
            </button>
        </div>

        <div class="space-y-2.5">
            @forelse ($notifications as $notif)
                <a href="{{ $notif['url'] ?? '#' }}"
                   x-show="filter === 'semua' || filter === '{{ $notif['type'] }}'"
                   class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-start gap-3 transition-all hover:border-orange-200 block {{ $notif['unread'] ? 'bg-orange-50/20' : '' }}">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 {{ $notif['type'] === 'order' ? 'bg-blue-100 text-blue-600' : 'bg-amber-100 text-amber-600' }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-[#191c1d] truncate">{{ $notif['title'] }}</h4>
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $notif['time'] }}</span>
                            </div>
                            <p class="text-[11px] text-[#58413b] mt-0.5 leading-relaxed">{{ $notif['desc'] }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="bg-white rounded-2xl p-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>
            @endforelse
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
