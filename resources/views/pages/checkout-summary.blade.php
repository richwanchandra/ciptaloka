<x-layouts.app title="Ringkasan Pesanan & Konfirmasi">

    <x-navbar variant="subpage" title="Ringkasan Pesanan" :backUrl="route('checkout.payment')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28">

        <!-- Produk & Desain (Figma 167:6757) -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#191c1d]">Produk & Desain</h3>
            <div class="flex items-center gap-3">
                <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=200&auto=format&fit=crop&q=80" 
                     alt="Kaos Custom" 
                     class="w-16 h-16 rounded-xl object-cover bg-slate-100">
                <div>
                    <h4 class="text-xs font-bold text-[#191c1d]">Kaos O-Neck RedMango Custom</h4>
                    <p class="text-[11px] text-[#58413b]">Ukuran L • Warna Putih • Sablon Depan A3</p>
                    <span class="text-xs font-bold text-[#f26b45] mt-1 block">Rp59.000</span>
                </div>
            </div>
        </div>

        <!-- Alamat & Pengiriman -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                <h3 class="text-sm font-bold text-[#191c1d]">Pengiriman</h3>
                <span class="text-[#f26b45] font-bold">JNE Reguler</span>
            </div>
            <p class="text-[#58413b]">Budi Santoso (+62 812-3456-7890)</p>
            <p class="text-slate-500">Jl. Sukajadi No. 128, Pasteur, Kec. Sukajadi, Kota Bandung 40162</p>
        </div>

        <!-- Metode Pembayaran Terpilih -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center justify-between text-xs">
            <div class="flex items-center gap-2">
                <div class="w-8 h-6 bg-blue-50 text-[#0e629f] font-bold text-[10px] rounded flex items-center justify-center">
                    BCA
                </div>
                <div>
                    <span class="font-bold text-[#191c1d] block">BCA Virtual Account</span>
                    <span class="text-[11px] text-slate-500">Verifikasi otomatis 24 jam</span>
                </div>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-[#047857] text-[10px] font-bold">Utama</span>
        </div>

        <!-- Rincian Pembayaran (Figma 167:6761) -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2 text-xs">
            <h3 class="text-sm font-bold text-[#191c1d] pb-1 border-b border-slate-100">Rincian Pembayaran</h3>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Subtotal Produk</span>
                <span class="font-bold text-[#191c1d]">Rp59.000</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Ongkir (JNE)</span>
                <span class="font-bold text-[#191c1d]">Rp15.000</span>
            </div>
            <div class="flex items-center justify-between text-[#58413b]">
                <span>Asuransi Pengiriman</span>
                <span class="font-bold text-[#191c1d]">Rp1.000</span>
            </div>
            <div class="flex items-center justify-between text-[#047857] font-semibold bg-emerald-50 p-2 rounded-lg">
                <span>Potongan Poin Cipta</span>
                <span>-Rp20.000</span>
            </div>
            <hr class="border-slate-100">
            <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                <span>Total Tagihan</span>
                <span class="text-[#f26b45] text-lg">Rp55.000</span>
            </div>
        </div>

    </div>

    @section('bottom-bar')
        <x-sticky-dock total="Rp55.000" 
                       originalTotal="Rp75.000" 
                       discountBadge="Konfirmasi Akhir Pesanan" 
                       btnText="Konfirmasi & Bayar" 
                       :btnHref="route('payment.pending')" />
    @endsection

</x-layouts.app>
