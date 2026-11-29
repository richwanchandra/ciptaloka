<x-layouts.app title="Status Pengajuan Retur">

    <x-navbar variant="subpage" title="Tiket #{{ $ticket }}" :backUrl="route('support.complaint')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <span class="text-[10px] text-slate-400 font-mono">NOMOR TIKET</span>
                    <h3 class="text-sm font-black font-mono text-[#191c1d]">#{{ $dbTicket->ticket_number }}</h3>
                    <span class="text-xs text-slate-500">Pesanan: #{{ $dbTicket->order?->order_number ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200">
                    <span class="text-[11px] font-bold text-blue-800">{{ ucfirst(str_replace('_', ' ', $dbTicket->status)) }}</span>
                </div>
            </div>

            <div class="bg-[#f3f4f5] rounded-xl p-3 text-xs space-y-1">
                <div class="font-bold text-[#191c1d]">{{ $dbTicket->issue_title }}</div>
                <p class="text-[#58413b]">{{ $dbTicket->description }}</p>
                @if($dbTicket->resolution_notes)
                    <p class="text-teal-800 font-semibold pt-1">Catatan QA / Admin: {{ $dbTicket->resolution_notes }}</p>
                @endif
            </div>

            @if($dbTicket->photo_evidence_url)
                <img src="{{ $dbTicket->photo_evidence_url }}" alt="Bukti Komplain" class="max-h-48 rounded-xl border border-slate-200 object-contain">
            @endif
        </div>
    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('support.contact') }}" class="flex-1 h-11 bg-[#f26b45] text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md">
                Chat Support Tiket
            </a>
        </div>
    @endsection

</x-layouts.app>
