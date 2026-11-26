<x-layouts.app title="Pratinjau & Simpan Desain">

    <x-navbar variant="subpage" title="Pratinjau Desain" :backUrl="route('studio')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28">
        <!-- Mockup Visual Card -->
        <div class="aspect-square bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center justify-center relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80" 
                 alt="Preview Desain" 
                 class="w-full h-full object-contain">
            
            <div class="absolute inset-[25%_25%_20%_25%] border-2 border-dashed border-[#f26b45] rounded-xl flex items-center justify-center p-2 bg-white/70 backdrop-blur-xs">
                <span class="text-sm font-black text-[#f26b45] tracking-tight uppercase">KREASI SPESIAL</span>
            </div>

            <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur px-2.5 py-1 rounded-full shadow-xs text-[10px] font-bold text-[#047857] flex items-center gap-1">
                <span>✓ Validasi Resolusi 300 DPI Aman</span>
            </div>
        </div>

        <!-- Validasi Area Cetak & Detail (Figma 167:6799) -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#191c1d]">Validasi Area Cetak & Spesifikasi</h3>
            
            <div class="space-y-2 text-xs text-[#58413b]">
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span>Posisi Sablon</span>
                    <strong class="text-[#191c1d]">Depan (Dada Tengah A3)</strong>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span>Ukuran Kaos</span>
                    <strong class="text-[#191c1d]">L (Lebar 53 cm, Panjang 73 cm)</strong>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span>Warna Kaos</span>
                    <strong class="text-[#191c1d]">Putih Solid</strong>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span>Teknik Cetak</span>
                    <strong class="text-[#047857]">DTF High Def Precision</strong>
                </div>
            </div>
        </div>

        <div class="bg-amber-50 rounded-xl p-3 border border-amber-100 text-xs text-amber-900 flex items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <p>Pastikan ejaan teks dan posisi gambar sudah benar. Desain akan langsung diproses ke mesin cetak setelah checkout.</p>
        </div>
    </div>

    @section('bottom-bar')
        <x-sticky-dock total="Rp59.000" 
                       originalTotal="" 
                       discountBadge="Siap Masuk Keranjang" 
                       btnText="Simpan ke Keranjang" 
                       :btnHref="route('cart.index')" />
    @endsection

</x-layouts.app>
