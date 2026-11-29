<x-layouts.app title="Pembayaran Belum Berhasil">

    <x-navbar variant="subpage" title="Status Pembayaran" :backUrl="route('home')" />

    <div class="px-6 py-8 flex-1 flex flex-col items-center justify-center text-center gap-4 pb-28">
        <div class="w-20 h-20 rounded-full bg-red-100 text-red-600 flex items-center justify-center shadow-lg shadow-red-500/20">
            <svg class="w-10 h-10 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        <div>
            <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-extrabold uppercase tracking-wider">
                {{ $order?->payment_status === 'rejected' ? 'Bukti Pembayaran Ditolak' : 'Transaksi Tertunda / Gagal' }}
            </span>
            <h1 class="text-xl font-black text-[#191c1d] mt-2">Pembayaran Belum Terverifikasi</h1>
            <p class="text-xs text-[#58413b] mt-1 max-w-xs">
                @if($order?->payment_rejection_reason)
                    Alasan Admin: <strong>{{ $order->payment_rejection_reason }}</strong>
                @else
                    Silakan unggah ulang bukti transfer yang valid untuk pesanan #{{ $order?->order_number ?? '' }}.
                @endif
            </p>
        </div>

        <div class="w-full flex flex-col gap-2 mt-2">
            <a href="{{ route('payment.pending', $order ? ['order' => $order->order_number] : []) }}"
               class="h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md">
                <span>Upload Ulang Bukti Bayar</span>
            </a>
            <a href="{{ route('support.contact') }}"
               class="h-11 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs rounded-xl flex items-center justify-center">
                Hubungi Customer Care
            </a>
        </div>
    </div>

</x-layouts.app>
