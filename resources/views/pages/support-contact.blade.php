<x-layouts.app title="Hubungi Kami & Layanan Pelanggan">

    <x-navbar variant="subpage" title="Bantuan & CS" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28">

        <!-- WhatsApp Support Direct Card (Figma 102:3087) -->
        <div class="bg-gradient-to-br from-emerald-700 to-teal-800 rounded-2xl p-5 text-white shadow-md flex flex-col gap-3">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-200">Customer Care Ciptaloka</span>
            <div>
                <h1 class="text-base font-black">Butuh Bantuan Cepat?</h1>
                <p class="text-xs text-emerald-100 mt-1 leading-relaxed">
                    Customer service kami siap membantu konsultasi desain, kendala checkout, atau cek pengiriman setiap hari (08:00 - 20:00 WIB).
                </p>
            </div>

            <a href="https://wa.me/6281234567890" target="_blank" 
               class="h-11 bg-white hover:bg-slate-100 text-emerald-800 font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-xs transition-colors mt-1">
                <span>Chat via WhatsApp Official</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.288.043.088.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
                </svg>
            </a>
        </div>

        <!-- FAQ Accordion -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5"
             x-data="{ activeFaq: 1 }">
            <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide mb-2">Pertanyaan Populer (FAQ)</h3>

            <!-- Q1 -->
            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                <button @click="activeFaq = activeFaq === 1 ? null : 1" class="w-full p-3 font-bold text-left text-slate-800 flex items-center justify-between bg-slate-50">
                    <span>Berapa lama proses pembuatan kaos custom?</span>
                    <span x-text="activeFaq === 1 ? '−' : '+'"></span>
                </button>
                <div x-show="activeFaq === 1" class="p-3 text-[11px] text-slate-600 leading-relaxed">
                    Proses produksi memakan waktu 1 hingga 3 hari kerja tergantung antrean sablon. Setelah QC lolos, paket langsung diserahkan ke kurir ekspedisi.
                </div>
            </div>

            <!-- Q2 -->
            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                <button @click="activeFaq = activeFaq === 2 ? null : 2" class="w-full p-3 font-bold text-left text-slate-800 flex items-center justify-between bg-slate-50">
                    <span>Apakah ada minimal order?</span>
                    <span x-text="activeFaq === 2 ? '−' : '+'"></span>
                </button>
                <div x-show="activeFaq === 2" class="p-3 text-[11px] text-slate-600 leading-relaxed">
                    Tidak ada! Di Ciptaloka, Anda bisa pesan mulai dari 1 pcs untuk pakaian, cangkir, bantal, casing HP, dan produk lainnya.
                </div>
            </div>

            <!-- Q3 -->
            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                <button @click="activeFaq = activeFaq === 3 ? null : 3" class="w-full p-3 font-bold text-left text-slate-800 flex items-center justify-between bg-slate-50">
                    <span>Bagaimana jika hasil sablon tidak sesuai?</span>
                    <span x-text="activeFaq === 3 ? '−' : '+'"></span>
                </button>
                <div x-show="activeFaq === 3" class="p-3 text-[11px] text-slate-600 leading-relaxed">
                    Kami memberikan Garansi Cetak Ulang Gratis atau 100% Refund jika terjadi cacat cetak dari pihak produksi. Cukup ajukan komplain via menu Retur.
                </div>
            </div>
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="account" />
    @endsection

</x-layouts.app>
