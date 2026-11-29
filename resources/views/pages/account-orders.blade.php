<x-layouts.app title="Riwayat Pesanan Saya">

    <x-navbar variant="subpage" title="Pesanan Saya" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{ activeTab: '{{ $status }}' }">

        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5">
            @foreach (['semua'=>'Semua', 'menunggu'=>'Menunggu Bayar', 'diproses'=>'Diproses / Kirim', 'selesai'=>'Selesai'] as $tabKey => $tabLabel)
                <button type="button" @click="activeTab = '{{ $tabKey }}'"
                        class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                        :class="activeTab === '{{ $tabKey }}' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600'">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse ($orders as $order)
                <div x-show="activeTab === 'semua' || activeTab === '{{ $order['tab_key'] }}'"
                     class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100 text-xs">
                        <span class="font-mono font-bold text-[#191c1d]">#{{ $order['id'] }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order['status_color'] === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $order['status'] }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <img src="{{ $order['image'] }}" alt="{{ $order['product'] }}" class="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-100">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-[#191c1d] leading-snug truncate">{{ $order['product'] }}</h4>
                            <p class="text-[11px] text-[#58413b] mt-0.5">{{ $order['qty'] }} Barang • {{ $order['date'] }}</p>
                            <span class="text-[10px] font-bold {{ $order['payment_status'] === 'paid' ? 'text-emerald-700' : 'text-blue-700' }} block mt-0.5">
                                {{ $order['payment_label'] }}
                            </span>
                            <span class="text-xs font-black text-[#f26b45] mt-1 block">{{ $order['total'] }}</span>
                        </div>
                    </div>

                    @if(!empty($order['address_summary']))
                        <div class="text-[10px] text-slate-500 bg-slate-50 rounded-lg px-2.5 py-1.5 truncate">
                            📍 {{ $order['address_summary'] }}
                            @if(!empty($order['tracking_number'])) • Resi: <strong class="font-mono">{{ $order['tracking_number'] }}</strong> @endif
                        </div>
                    @endif

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2 flex-wrap">
                        @if($order['can_cancel'] ?? false)
                            <form method="POST" action="{{ route('account.orders.cancel', ['order' => $order['id']]) }}"
                                  onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan otomatis.')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 border border-red-300 text-red-600 hover:bg-red-50 font-bold text-xs rounded-lg">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                        @if($order['payment_status'] !== 'paid' && $order['raw_status'] !== 'cancelled')
                            <a href="{{ route('payment.pending', ['order' => $order['id']]) }}"
                               class="px-3 py-1.5 border border-[#f26b45] text-[#f26b45] hover:bg-orange-50 font-bold text-xs rounded-lg">
                                Upload Bukti Bayar
                            </a>
                        @endif
                        <a href="{{ route('order.tracking', ['id' => $order['id']]) }}"
                           class="px-3 py-1.5 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-lg shadow-xs transition-colors">
                            Lacak Status
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 text-center text-xs text-slate-500">
                    Belum ada pesanan. <a href="{{ route('catalog') }}" class="text-[#f26b45] font-bold underline">Belanja Sekarang</a>
                </div>
            @endforelse
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
