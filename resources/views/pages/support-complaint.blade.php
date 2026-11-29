<x-layouts.app title="Pusat Komplain & Garansi Retur">

    <x-navbar variant="subpage" title="Komplain & Retur" :backUrl="route('account.dashboard')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <div class="bg-gradient-to-r from-teal-900 to-slate-900 rounded-2xl p-4 text-white shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-300">Garansi Pabrik 100%</span>
            <h1 class="text-base font-black mt-1">Jaminan Kualitas Cetak &amp; Sablon</h1>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                Salah cetak, jahitan rusak, atau ukuran tidak sesuai pesanan? Kami siap ganti barang baru atau refund 100%.
            </p>
        </div>

        <div class="flex flex-col gap-2">
            <a href="{{ route('support.complaint.create') }}"
               class="h-12 bg-[#ba1a1a] hover:bg-red-700 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md">
                <span>+ Ajukan Komplain Pesanan Baru</span>
            </a>
        </div>

        @if(isset($tickets) && $tickets->isNotEmpty())
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5 text-xs">
            <h3 class="font-bold text-[#191c1d]">Tiket Komplain Anda</h3>
            @foreach($tickets as $t)
            <a href="{{ route('support.return.status', ['ticket' => $t->ticket_number]) }}"
               class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-orange-50/50 border border-slate-100">
                <div>
                    <div class="font-mono font-bold text-[#191c1d]">#{{ $t->ticket_number }}</div>
                    <div class="text-[11px] text-[#58413b]">{{ $t->issue_title }}</div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">
                    {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                </span>
            </a>
            @endforeach
        </div>
        @endif

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
