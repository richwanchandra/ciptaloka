<x-layouts.app title="Pelacakan Pesanan {{ $id }}">

    <x-navbar variant="subpage" title="Pelacakan #{{ $id }}" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 pb-28 md:pb-8">

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols (5/7 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN (Mobile Full / Tablet 5 cols): Status Card & Details -->
            <div class="md:col-span-5 flex flex-col gap-4">
                
                <!-- Status Card with Pulsing Dot (Figma 102:303 & 102:3967) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] text-slate-400 font-mono">ID PESANAN</span>
                            <h3 class="text-sm font-black font-mono text-[#191c1d]">#{{ $id }}</h3>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                            <span class="text-[11px] font-bold text-amber-800">Sedang Diproduksi</span>
                        </div>
                    </div>

                    <!-- Product Summary Row -->
                    <div class="flex items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=200&auto=format&fit=crop&q=80" 
                             alt="Kaos Custom" 
                             class="w-12 h-12 rounded-lg object-cover bg-slate-100">
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-[#191c1d]">Kaos O-Neck RedMango Custom</h4>
                            <p class="text-[11px] text-[#58413b]">Putih • L • Sablon Digital DTF</p>
                        </div>
                    </div>

                    <!-- Estimated Delivery -->
                    <div class="bg-blue-50/70 p-2.5 rounded-xl flex items-center justify-between text-xs text-blue-900">
                        <span>Estimasi Tiba di Alamat:</span>
                        <strong class="font-bold">26 - 27 Nov 2026</strong>
                    </div>
                </div>

                <!-- Need Help or Report Issue -->
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    <span class="text-[#58413b]">Ada kendala pada pesanan ini?</span>
                    <a href="{{ route('support.complaint.create') }}" class="font-bold text-[#f26b45] hover:underline">
                        Ajukan Komplain
                    </a>
                </div>

            </div>

            <!-- RIGHT COLUMN (Mobile Full / Tablet 7 cols): Live Timeline Stages -->
            <div class="md:col-span-7 flex flex-col gap-4">
                
                <!-- Live Timeline Stages (Figma 102:3971) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <h4 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide mb-4">
                        Riwayat & Timeline Produksi
                    </h4>

                    <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                        @foreach ($timeline as $index => $item)
                            <div class="relative">
                                <!-- Node Circle -->
                                <div class="absolute -left-6 top-0 w-4 h-4 rounded-full border-2 border-white shadow-xs flex items-center justify-center {{ $item['done'] ? ($item['current'] ?? false ? 'bg-[#f26b45] ring-4 ring-[#ffdbd1]' : 'bg-[#047857]') : 'bg-slate-300' }}">
                                    @if($item['done'] && !($item['current'] ?? false))
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-baseline justify-between">
                                        <h5 class="text-xs font-bold {{ $item['current'] ?? false ? 'text-[#f26b45]' : ($item['done'] ? 'text-[#191c1d]' : 'text-slate-400') }}">
                                            {{ $item['title'] }}
                                        </h5>
                                    </div>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $item['time'] }}</span>
                                    <p class="text-[11px] text-[#58413b] mt-1 leading-relaxed">
                                        {{ $item['desc'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('support.contact') }}" class="flex-1 h-11 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md">
                Hubungi Bantuan
            </a>
        </div>
    @endsection

</x-layouts.app>
