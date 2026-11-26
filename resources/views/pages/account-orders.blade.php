<x-layouts.app title="Riwayat Pesanan Saya">

    <x-navbar variant="subpage" title="Pesanan Saya" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{ activeTab: '{{ $status }}' }">

        <!-- Tabs Status Pesanan (Figma 167:6810) -->
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5">
            <button @click="activeTab = 'semua'" 
                    class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="activeTab === 'semua' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Semua
            </button>
            <button @click="activeTab = 'menunggu'" 
                    class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="activeTab === 'menunggu' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Menunggu Bayar
            </button>
            <button @click="activeTab = 'diproses'" 
                    class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="activeTab === 'diproses' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Diproses
            </button>
            <button @click="activeTab = 'selesai'" 
                    class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="activeTab === 'selesai' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                Selesai
            </button>
        </div>

        <!-- Orders List -->
        <div class="space-y-3">
            @foreach ($orders as $order)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100 text-xs">
                        <span class="font-mono font-bold text-[#191c1d]">#{{ $order['id'] }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order['status_color'] === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $order['status'] }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <img src="{{ $order['image'] }}" alt="{{ $order['product'] }}" class="w-16 h-16 rounded-xl object-cover bg-slate-100">
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-[#191c1d] leading-snug">{{ $order['product'] }}</h4>
                            <p class="text-[11px] text-[#58413b] mt-0.5">{{ $order['qty'] }} Barang • {{ $order['date'] }}</p>
                            <span class="text-xs font-black text-[#f26b45] mt-1 block">{{ $order['total'] }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                        <a href="{{ route('order.tracking', ['id' => $order['id']]) }}" 
                           class="px-3 py-1.5 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-lg shadow-xs transition-colors">
                            Lacak Status
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
