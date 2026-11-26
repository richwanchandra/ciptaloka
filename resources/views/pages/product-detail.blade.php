<x-layouts.app title="{{ $product['name'] }}">

    <!-- Top Navigation Bar -->
    <x-navbar variant="subpage" title="Detail Produk" :backUrl="route('catalog')" />

    <div class="px-4 py-3 flex-1 pb-28 md:pb-8"
         x-data="{
             selectedColor: 'Putih',
             selectedSize: 'L',
             selectedSide: 'depan',
             qty: 1,
             showSizeChartModal: false,
             colors: {{ Js::from($product['colors']) }},
             get activeSwatch() { return this.colors.find(c => c.name === this.selectedColor) || this.colors[0] || {}; },
             get colorHex() { return this.activeSwatch.hex || '#ffffff'; },
             get colorImage() { return this.activeSwatch.image || null; },
             get isLight() { const h = this.colorHex.replace('#',''); const r=parseInt(h.substr(0,2),16),g=parseInt(h.substr(2,2),16),b=parseInt(h.substr(4,2),16); return (r*0.299+g*0.587+b*0.114) > 186; },
         }">

        <!-- Breadcrumb Navigation (Figma 102:2055) -->
        <div class="flex items-center gap-1.5 text-xs text-[#58413b] mb-3">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog') }}" class="hover:underline">Kaos & Jaket</a>
            <span>/</span>
            <span class="text-[#191c1d] font-bold truncate">Kaos RedMango</span>
        </div>

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols (6/6 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN (Mobile Full / Tablet 6 cols): Interactive Mockup Canvas -->
            <div class="md:col-span-6 flex flex-col gap-3">
                
                <!-- Section - Interactive Mockup Canvas Container (Figma 102:2118) -->
                <div class="aspect-square bg-white rounded-2xl p-4 shadow-sm border border-slate-100 relative flex items-center justify-center overflow-hidden">
                    <!-- Mockup T-Shirt Realistic Graphic -->
                    <div class="w-full h-full relative flex items-center justify-center">
                        <!-- T-shirt Background Illustration (recolor mengikuti base color) -->
                        <template x-if="colorImage">
                            <img :src="colorImage" :alt="'Kaos ' + selectedColor"
                                 class="w-full h-full object-contain rounded-xl">
                        </template>
                        <svg x-show="!colorImage" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="teeShade" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#000" stop-opacity="0.07"/>
                                    <stop offset="55%" stop-color="#000" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity="0.12"/>
                                </linearGradient>
                            </defs>
                            <path :fill="colorHex"
                                  stroke="#00000033" stroke-width="2"
                                  d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 Q112 352 122 352 L278 352 Q288 352 288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
                            <path fill="url(#teeShade)"
                                  d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 Q112 352 122 352 L278 352 Q288 352 288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3"
                                  d="M140 62 C150 94 180 106 200 106 C220 106 250 94 260 62"/>
                            <path fill="none" :stroke="isLight ? '#cbd5e1' : '#ffffff33'" stroke-width="2"
                                  d="M112 300 L288 300"/>
                        </svg>
                        
                        <!-- Bounding Box Indicator for Custom Print Area (Figma 102:2122) -->
                        <div class="absolute inset-[20%_25%_18%_25%] border-2 border-dashed border-[#f26b45]/70 rounded-xl bg-orange-500/5 flex flex-col items-center justify-center p-2 text-center pointer-events-none">
                            <span class="w-8 h-8 rounded-full bg-[#f26b45]/20 text-[#f26b45] flex items-center justify-center mb-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </span>
                            <span class="text-[10px] font-extrabold text-[#a93715] tracking-wide uppercase">Area Cetak A3</span>
                            <span class="text-[9px] text-slate-500">Maksimal 32 x 48 cm</span>
                        </div>
                    </div>

                    <!-- Side Toggle Button (Depan / Belakang) -->
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-md rounded-full p-1 shadow-md border border-slate-200 flex items-center gap-1 text-[11px] font-bold">
                        <button type="button" 
                                @click="selectedSide = 'depan'" 
                                :class="selectedSide === 'depan' ? 'bg-[#f26b45] text-white shadow-xs' : 'text-slate-600'" 
                                class="px-3 py-1 rounded-full transition-all">
                            Depan
                        </button>
                        <button type="button" 
                                @click="selectedSide = 'belakang'" 
                                :class="selectedSide === 'belakang' ? 'bg-[#f26b45] text-white shadow-xs' : 'text-slate-600'" 
                                class="px-3 py-1 rounded-full transition-all">
                            Belakang
                        </button>
                    </div>
                </div>

                <!-- Quality Specs Pill Row -->
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-white rounded-xl p-2 border border-slate-100 shadow-2xs">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold">Bahan</span>
                        <span class="text-xs font-bold text-slate-800">Combed 30s</span>
                    </div>
                    <div class="bg-white rounded-xl p-2 border border-slate-100 shadow-2xs">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold">Teknik</span>
                        <span class="text-xs font-bold text-slate-800">DTF / Polyflex</span>
                    </div>
                    <div class="bg-white rounded-xl p-2 border border-slate-100 shadow-2xs">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold">Garansi</span>
                        <span class="text-xs font-bold text-teal-700">100% Retur</span>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (Mobile Full / Tablet 6 cols): Specs, Variants & CTAs -->
            <div class="md:col-span-6 flex flex-col gap-3.5">
                
                <!-- Section - Product Core Specs (Figma 102:2066) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <h1 class="text-lg font-black text-[#191c1d] leading-snug">
                        {{ $product['name'] }}
                    </h1>

                    <div class="flex items-baseline gap-2">
                        <span class="text-[10px] font-bold text-[#8c716a] uppercase tracking-wider">Mulai</span>
                        <span class="text-2xl font-black text-[#f26b45]">{{ $product['price'] }}</span>
                        <span class="text-xs text-slate-400">/ pcs (Satuan)</span>
                    </div>

                    <p class="text-xs text-[#58413b] leading-relaxed">
                        {{ $product['description'] }}
                    </p>

                    <!-- Production ETD Banner (Figma 102:2075) -->
                    <div class="bg-[#f3f4f5] rounded-xl p-3 flex items-center gap-3 mt-1">
                        <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-[#191c1d]">Estimasi Siap Kirim</h4>
                            <p class="text-[11px] text-[#58413b]">1 - 3 hari kerja (Kilat & Terjamin)</p>
                        </div>
                    </div>
                </div>

                <!-- Section - Color Selector (Figma 102:2088) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#191c1d]">Pilih Warna Kaos:</span>
                        <span class="text-xs font-extrabold text-[#f26b45]" x-text="selectedColor">Putih</span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <template x-for="c in colors" :key="c.name">
                            <button type="button"
                                    @click="selectedColor = c.name"
                                    :title="c.name"
                                    class="w-8 h-8 rounded-full border-2 transition-all flex items-center justify-center shadow-xs"
                                    :style="'background-color:' + c.hex"
                                    :class="selectedColor === c.name ? 'border-[#f26b45] ring-2 ring-[#f26b45]/30' : 'border-slate-300'">
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Section - Size Selector (Figma 102:2104) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#191c1d]">Pilih Ukuran:</span>
                        <button type="button" 
                                @click="showSizeChartModal = true" 
                                class="text-xs text-blue-600 hover:underline flex items-center gap-1 font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Panduan Ukuran</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-5 gap-2">
                        @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                            <button type="button" 
                                    @click="selectedSize = '{{ $size }}'"
                                    :class="selectedSize === '{{ $size }}' ? 'border-[#f26b45] bg-[#fff6f3] text-[#f26b45] font-black' : 'border-slate-200 text-slate-700 bg-white'"
                                    class="py-2 text-center rounded-xl border text-xs font-bold transition-all shadow-2xs">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tablet Inline Action Box -->
                <div class="hidden md:flex flex-col gap-2 mt-1">
                    <a href="{{ route('studio') }}" 
                       class="h-12 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-sm rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <span>Mulai Desain Sekarang</span>
                    </a>
                </div>

            </div>

        </div>

        <!-- Size Chart Modal -->
        <x-modal name="showSizeChartModal" title="Panduan Ukuran Kaos RedMango">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-200 rounded-lg">
                    <thead class="bg-slate-100 text-slate-700 font-bold">
                        <tr>
                            <th class="p-2 border-b">Size</th>
                            <th class="p-2 border-b">Lebar Dada (cm)</th>
                            <th class="p-2 border-b">Panjang (cm)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        <tr><td class="p-2 font-bold">S</td><td class="p-2">47</td><td class="p-2">67</td></tr>
                        <tr><td class="p-2 font-bold">M</td><td class="p-2">50</td><td class="p-2">70</td></tr>
                        <tr class="bg-orange-50/60 font-semibold text-[#f26b45]"><td class="p-2 font-bold">L</td><td class="p-2">53</td><td class="p-2">73</td></tr>
                        <tr><td class="p-2 font-bold">XL</td><td class="p-2">56</td><td class="p-2">75</td></tr>
                        <tr><td class="p-2 font-bold">XXL</td><td class="p-2">59</td><td class="p-2">77</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">* Toleransi ukuran 1 - 2 cm karena proses jahit dan susut bahan.</p>
        </x-modal>

    </div>

    <!-- Mobile Sticky Bottom CTA Bar (Hidden on Tablet) -->
    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp59.000" 
                           originalTotal="" 
                           discountBadge="Garansi 100% Retur" 
                           btnText="Mulai Desain" 
                           :btnHref="route('studio')" />
        </div>
    @endsection

</x-layouts.app>
