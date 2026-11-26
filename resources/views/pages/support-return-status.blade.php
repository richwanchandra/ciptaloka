<x-layouts.app title="Status Pengajuan Retur">

    <x-navbar variant="subpage" title="Tiket #{{ $ticket }}" :backUrl="route('support.complaint')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <!-- Header Status Tiket Komplain Card (Figma 102:288) -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <span class="text-[10px] text-slate-400 font-mono">NOMOR TIKET</span>
                    <h3 class="text-sm font-black font-mono text-[#191c1d]">#{{ $ticket }}</h3>
                    <span class="text-xs text-slate-500">Pesanan: #CL-8849201</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    <span class="text-[11px] font-bold text-blue-800">Sedang Ditinjau QC</span>
                </div>
            </div>

            <!-- Estimasi Waktu Tanggapan Pill (Figma 102:309) -->
            <div class="bg-[#f3f4f5] rounded-xl p-3 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-[#191c1d]">Estimasi Tanggapan Admin</h4>
                    <p class="text-[11px] text-[#58413b]">Maksimal dalam 4 jam kerja hari ini</p>
                </div>
            </div>
        </div>

        <!-- Timeline Status Retur -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-4">
            <h4 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">Status Alur Pengajuan</h4>

            <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 text-xs">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-[#047857] border-2 border-white flex items-center justify-center text-white">
                        ✓
                    </div>
                    <strong class="text-[#191c1d] block">Komplain Diajukan</strong>
                    <span class="text-[10px] text-slate-400">24 Nov 2026, 08:30 WIB</span>
                    <p class="text-[#58413b] mt-0.5">Bukti foto dan detail pesanan telah diterima sistem.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-[#f26b45] ring-4 ring-[#ffdbd1] border-2 border-white flex items-center justify-center"></div>
                    <strong class="text-[#f26b45] block">Pemeriksaan Tim Quality Control</strong>
                    <span class="text-[10px] text-slate-400">Sedang berlangsung</span>
                    <p class="text-[#58413b] mt-0.5">Tim sedang memverifikasi file cetak asli terhadap foto cacat.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative opacity-50">
                    <div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-slate-300 border-2 border-white"></div>
                    <strong class="text-slate-500 block">Penyelesaian (Cetak Ulang / Refund)</strong>
                    <span class="text-[10px] text-slate-400">Menunggu persetujuan</span>
                    <p class="text-[#58413b] mt-0.5">Penerbitan resi baru atau pengembalian dana penuh.</p>
                </div>
            </div>
        </div>

    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('support.contact') }}" class="flex-1 h-11 bg-[#f26b45] text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md shadow-orange-500/20">
                Chat Support Tiket
            </a>
        </div>
    @endsection

</x-layouts.app>
