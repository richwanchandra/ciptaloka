<x-layouts.app title="Beranda Custom Print Satuan">

    <!-- Brand Header -->
    <x-navbar variant="brand" />

    <div class="flex-1 flex flex-col gap-5 px-4 pt-4 pb-24">

        <!-- Hero Section Personalization (Figma 102:1912) -->
        <div class="relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-[#f8f9fa] via-orange-50/40 to-slate-100 border border-slate-200/80 shadow-sm">
            <!-- Decorative Splashes / Blurs (Figma 102:1914) -->
            <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-[#f26b45]/15 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-10 -left-10 w-36 h-36 rounded-full bg-blue-400/20 blur-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col gap-3">
                <!-- Tag: Tanpa Minimum Order -->
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white shadow-xs border border-orange-100 self-start">
                    <span class="w-2 h-2 rounded-full bg-[#f26b45]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#f26b45]">Tanpa Minimum Order</span>
                </div>

                <!-- Main Value Proposition (Figma 102:1924) -->
                <div>
                    <h1 class="text-2xl font-black text-[#191c1d] tracking-tight leading-tight">
                        Bebas berkreasi.<br>
                        <span class="text-[#f26b45] font-extrabold">Mulai 1 pcs.</span>
                    </h1>
                    <p class="text-sm font-semibold text-[#58413b] mt-1">
                        Bukan sekadar barang. Ini kamu.
                    </p>
                    <p class="text-xs text-[#8c716a] mt-1 leading-relaxed">
                        Ubah ide jadi kaos, mug, dan hadiah yang punya cerita unikmu sendiri.
                    </p>
                </div>

                <!-- CTA Button (Figma 102:1930) -->
                <div class="flex flex-col gap-2.5 mt-2">
                    <a href="{{ route('studio') }}" 
                       class="h-[52px] bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-base rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                        <span>Mulai Buat Custom</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <!-- Badges Row (Figma 102:1936) -->
                    <div class="flex items-center justify-center gap-4 text-[11px] font-semibold text-[#58413b] pt-1">
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Pratinjau 3D Instan</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Garansi Kualitas 100%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Mau custom apa? Category Grid 3x2 (Figma 102:1787) -->
        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#191c1d]">Mau custom apa?</h2>
                    <p class="text-xs text-[#58413b]">Pilih media terbaik untuk kreasi spesialmu</p>
                </div>
                <a href="{{ route('catalog') }}" class="text-xs font-bold text-[#0e629f] hover:underline flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <!-- Category Grid: 3 cols x 2 rows on mobile, 6 cols on tablet (Figma 102:1798) -->
            <div class="grid grid-cols-3 md:grid-cols-6 gap-2.5">
                @foreach ($categories as $cat)
                    <a href="{{ route('catalog', ['category' => $cat['slug']]) }}" 
                       class="bg-white rounded-xl p-2.5 shadow-sm border border-slate-100 flex flex-col items-center text-center hover:border-orange-300 hover:shadow-md transition-all group">
                        <div class="aspect-square w-full rounded-lg bg-slate-100 overflow-hidden mb-2 relative">
                            <img src="{{ $cat['image'] }}" alt="{{ $cat['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <span class="text-xs font-bold text-[#191c1d] truncate w-full">{{ $cat['name'] }}</span>
                        <span class="text-[10px] text-[#58413b]">{{ $cat['sub'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Section: Favorit untuk dikreasikan (Product Cards) (Figma 102:1945) -->
        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <h2 class="text-base font-bold text-[#191c1d]">Favorit untuk dikreasikan</h2>
                    </div>
                    <p class="text-xs text-[#58413b]">Produk paling dicari dengan hasil sablon terbaik</p>
                </div>
            </div>

            <!-- 2-Column Product Grid on Mobile, 4-Column on Tablet -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach ($featuredProducts as $item)
                    <div class="bg-white rounded-xl p-3 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-all">
                        <div>
                            <div class="aspect-square rounded-lg bg-slate-100 overflow-hidden relative mb-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-blue-500/20 text-[#001d35] text-[9px] font-bold">
                                    {{ $item['category'] }}
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-[#191c1d] line-clamp-2 leading-snug">
                                {{ $item['name'] }}
                            </h3>
                            <div class="flex items-center gap-1 text-[10px] text-amber-500 font-bold mt-1">
                                <span>★ {{ $item['rating'] }}</span>
                                <span class="text-slate-400 font-normal">({{ $item['reviews'] }})</span>
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-[#f26b45]">{{ $item['price'] }}</span>
                            <a href="{{ route('products.show', ['slug' => $item['slug']]) }}" 
                               class="px-2.5 py-1 rounded-lg bg-[#f26b45] hover:bg-orange-600 text-white text-[11px] font-bold shadow-xs">
                                Desain
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Section: Dari ide ke genggaman (3 Langkah) (Figma 102:1843) -->
        <section class="bg-[#f3f4f5] rounded-2xl p-4 flex flex-col gap-3">
            <div class="text-center">
                <h2 class="text-base font-bold text-[#191c1d]">Dari ide ke genggaman</h2>
                <p class="text-xs text-[#58413b]">Mudahnya wujudkan barang idamanmu dalam 3 langkah singkat</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                <!-- Step 1 -->
                <div class="bg-white rounded-xl p-3 shadow-xs flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#ffdbd1] text-[#3b0900] font-black text-base flex items-center justify-center shrink-0">
                        01
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Pilih Produk</h4>
                        <p class="text-[11px] text-[#58413b]">Pilih dari ratusan katalog pakaian, mug, sampai dekorasi rumah.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="bg-white rounded-xl p-3 shadow-xs flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#ffdbd1] text-[#3b0900] font-black text-base flex items-center justify-center shrink-0">
                        02
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Buat Desainmu</h4>
                        <p class="text-[11px] text-[#58413b]">Upload foto, ketik teks, atau gunakan editor drag & drop kami.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="bg-white rounded-xl p-3 shadow-xs flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#ffdbd1] text-[#3b0900] font-black text-base flex items-center justify-center shrink-0">
                        03
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Kami Cetak & Kirim</h4>
                        <p class="text-[11px] text-[#58413b]">Diproduksi presisi standar industri dan diantar aman ke alamatmu.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Kepercayaan & Konsultasi (Figma 102:1878) -->
        <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
            <div>
                <h2 class="text-base font-bold text-[#191c1d]">
                    Kecil pesanannya.<br>
                    <span class="text-[#f26b45]">Besar kemungkinannya.</span>
                </h2>
                <p class="text-xs text-[#58413b] mt-0.5">Komitmen kami untuk setiap karya yang kamu percayakan.</p>
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-3 p-2 rounded-lg bg-slate-50">
                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-700 text-xs font-bold">1</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Mulai dari Satu Pcs</h4>
                        <p class="text-[11px] text-[#58413b]">Beli satuan untuk hadiah tanpa syarat minimum order.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-2 rounded-lg bg-blue-50/50">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold">2</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Bantuan Desain Gratis</h4>
                        <p class="text-[11px] text-[#58413b]">Tim grafis kami siap bantu optimasi resolusi cetak.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-2 rounded-lg bg-emerald-50/50">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 text-xs font-bold">3</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#191c1d]">Siap Dikirim 1-3 Hari</h4>
                        <p class="text-[11px] text-[#58413b]">Proses cetak kilat dengan garansi akurasi warna.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('support.contact') }}" class="h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition-all mt-1 shadow-sm">
                <span>Konsultasi Desain WhatsApp</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </a>
        </section>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="home" />
    @endsection

</x-layouts.app>
