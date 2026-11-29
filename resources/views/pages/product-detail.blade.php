<x-layouts.app title="{{ $product['name'] }}">

    <!-- Top Navigation Bar -->
    <x-navbar variant="subpage" title="Detail Produk" :backUrl="route('catalog')" />

    <div class="px-4 py-3 flex-1 pb-[calc(7rem+env(safe-area-inset-bottom))] md:pb-8"
         x-data="{
             selectedColor: {{ Js::from($product['colors'][0]['name'] ?? 'Putih') }},
             selectedSize: {{ Js::from($product['sizes'][2] ?? ($product['sizes'][0] ?? 'One Size')) }},
             selectedSide: 'depan',
             qty: 1,
             showSizeChartModal: false,
             colors: {{ Js::from($product['colors']) }},
             variants: {{ Js::from($product['variants']) }},
             previewType: {{ Js::from($product['preview_type']) }},
             trackStock: {{ Js::from($product['track_stock']) }},
             productStock: {{ Js::from($product['product_stock']) }},
             lowStockThreshold: {{ Js::from($product['low_stock_threshold']) }},
             requiresDeviceModel: {{ Js::from($product['requires_device_model']) }},
             deviceStock: {{ Js::from($product['device_stock']) }},
             get activeSwatch() { return this.colors.find(c => c.name === this.selectedColor) || this.colors[0] || {}; },
             get studioUrl() { if (this.isOutOfStock) return '#'; return `{{ route('studio', ['product' => $product['slug']]) }}?color=${encodeURIComponent(this.selectedColor)}&size=${encodeURIComponent(this.selectedSize)}`; },
             get colorHex() { return this.activeSwatch.hex || '#ffffff'; },
             get colorImage() { return this.activeSwatch.image || null; },
             get isLight() { const h = this.colorHex.replace('#',''); const r=parseInt(h.substr(0,2),16),g=parseInt(h.substr(2,2),16),b=parseInt(h.substr(4,2),16); return (r*0.299+g*0.587+b*0.114) > 186; },
             get selectedVariant() {
                 if (!this.variants.length) return null;
                 return this.variants.find(v => v.color === this.selectedColor && v.size === this.selectedSize)
                     || this.variants.find(v => v.color === this.selectedColor)
                     || null;
             },
             get availableStock() {
                 if (!this.trackStock) return null;
                 const base = !this.variants.length ? this.productStock : (this.selectedVariant ? this.selectedVariant.stock : 0);
                 return this.requiresDeviceModel ? Math.min(base, this.deviceStock) : base;
             },
             get isOutOfStock() { return this.trackStock && this.availableStock !== null && this.availableStock <= 0; },
             get isLowStock() { return this.trackStock && this.availableStock !== null && this.availableStock > 0 && this.availableStock <= this.lowStockThreshold; },
             get stockLabel() {
                 if (!this.trackStock) return 'Stok Tersedia';
                 if (this.availableStock === null) return 'Stok Tersedia';
                 return this.availableStock <= 0 ? 'Stok Habis' : (this.isLowStock ? `Tersisa ${this.availableStock} pcs` : 'Stok Tersedia');
             },
             get stockBadgeClass() {
                 return this.isOutOfStock ? 'bg-red-100 text-red-700' : (this.isLowStock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700');
             },
             isColorOut(name) {
                 if (!this.trackStock || !this.variants.length) return false;
                 return !this.variants.some(v => v.color === name && v.stock > 0);
             },
             isSizeOut(size) {
                 if (!this.trackStock || !this.variants.length) return false;
                 const match = this.variants.find(v => v.color === this.selectedColor && v.size === size);
                 return !match || match.stock <= 0;
             },
             selectColor(name) {
                 this.selectedColor = name;
                 if (this.variants.length && this.isSizeOut(this.selectedSize)) {
                     const alternative = this.variants.find(v => v.color === name && v.stock > 0);
                     if (alternative) this.selectedSize = alternative.size;
                 }
             },
             initSelection() {
                 if (this.stockTracked && this.variants.length && this.isOutOfStock) {
                     const alternative = this.variants.find(v => v.color === this.selectedColor && v.stock > 0)
                         || this.variants.find(v => v.stock > 0);
                     if (alternative) {
                         this.selectedColor = alternative.color;
                         this.selectedSize = alternative.size;
                     }
                 }
             },
         }"
         x-init="window.productStudioUrl = () => $data.studioUrl; initSelection()">

        <!-- Breadcrumb Navigation (Figma 102:2055) -->
        <div class="flex items-center gap-1.5 text-xs text-[#58413b] mb-3">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog') }}" class="hover:underline">{{ $product['category_name'] }}</a>
            <span>/</span>
            <span class="text-[#191c1d] font-bold truncate">{{ $product['name'] }}</span>
        </div>

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols (6/6 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">

            <!-- LEFT COLUMN (Mobile Full / Tablet 6 cols): Interactive Mockup Canvas -->
            <div class="md:col-span-6 flex flex-col gap-3">

                <!-- Section - Interactive Mockup Canvas Container (Figma 102:2118) -->
                <div class="aspect-square bg-white rounded-2xl p-4 shadow-sm border border-slate-100 relative flex items-center justify-center overflow-hidden">
                    <!-- Mockup T-Shirt Realistic Graphic -->
                    <div class="w-full h-full relative flex items-center justify-center" data-preview-type="{{ $product['preview_type'] }}">
                        <!-- Existing shirt preview and fallback -->
                        <template x-if="colorImage">
                            <img :src="colorImage" :alt="'Mockup ' + selectedColor"
                                 class="w-full h-full object-contain rounded-xl">
                        </template>
                        <svg x-show="previewType === 'shirt' && !colorImage" data-preview="shirt" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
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

                        <!-- Ceramic mug -->
                        <svg x-show="previewType === 'mug' && !colorImage" data-preview="mug" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="mugShade" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#000" stop-opacity="0.14"/>
                                    <stop offset="18%" stop-color="#fff" stop-opacity="0.18"/>
                                    <stop offset="72%" stop-color="#fff" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity="0.16"/>
                                </linearGradient>
                            </defs>
                            <ellipse cx="200" cy="96" rx="112" ry="28" fill="#d9dde2" stroke="#1f2937" stroke-opacity=".35" stroke-width="3"/>
                            <ellipse cx="200" cy="94" rx="92" ry="18" :fill="colorHex" stroke="#1f2937" stroke-opacity=".22" stroke-width="3"/>
                            <ellipse cx="200" cy="94" rx="78" ry="11" fill="#4b5563" fill-opacity=".42"/>
                            <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M88 112 C88 100 96 96 112 96 L288 96 C304 96 312 100 312 112 L300 304 C298 332 278 344 200 344 C122 344 102 332 100 304 Z"/>
                            <path fill="url(#mugShade)" d="M88 112 C88 100 96 96 112 96 L288 96 C304 96 312 100 312 112 L300 304 C298 332 278 344 200 344 C122 344 102 332 100 304 Z"/>
                            <path fill="none" stroke="#00000055" stroke-width="18" d="M308 144 C388 144 388 282 308 282"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="8" d="M308 154 C364 154 364 272 308 272"/>
                            <ellipse cx="200" cy="322" rx="96" ry="16" fill="#000" fill-opacity=".08"/>
                        </svg>

                        <!-- Canvas tote bag -->
                        <svg x-show="previewType === 'tote' && !colorImage" data-preview="tote" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="toteShade" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#fff" stop-opacity=".22"/>
                                    <stop offset="60%" stop-color="#000" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity=".16"/>
                                </linearGradient>
                            </defs>
                            <path fill="none" :stroke="isLight ? '#64748b' : '#d1d5db'" stroke-width="14" d="M145 156 C145 72 255 72 255 156"/>
                            <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M82 142 Q200 126 318 142 L300 344 Q200 358 100 344 Z"/>
                            <path fill="url(#toteShade)" d="M82 142 Q200 126 318 142 L300 344 Q200 358 100 344 Z"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M100 344 Q200 358 300 344"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff33'" stroke-width="2" d="M112 162 L126 330 M288 162 L274 330"/>
                        </svg>

                        <!-- Hooded sweatshirt -->
                        <svg x-show="previewType === 'hoodie' && !colorImage" data-preview="hoodie" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="hoodieShade" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#fff" stop-opacity=".12"/>
                                    <stop offset="72%" stop-color="#000" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity=".14"/>
                                </linearGradient>
                            </defs>
                            <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L282 112 L338 154 L306 214 L278 198 L286 342 Q200 358 114 342 L122 198 L94 214 L62 154 L118 112 Z"/>
                            <path fill="url(#hoodieShade)" d="M142 92 C154 54 246 54 258 92 L282 112 L338 154 L306 214 L278 198 L286 342 Q200 358 114 342 L122 198 L94 214 L62 154 L118 112 Z"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L232 132 Q200 148 168 132 Z"/>
                            <path :fill="colorHex" stroke="#00000033" stroke-width="2" d="M138 284 Q200 270 262 284 L250 334 Q200 344 150 334 Z"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M200 132 L200 274"/>
                            <circle cx="200" cy="144" r="4" :fill="isLight ? '#64748b' : '#e5e7eb'"/>
                            <circle cx="200" cy="168" r="4" :fill="isLight ? '#64748b' : '#e5e7eb'"/>
                        </svg>

                        <!-- Rounded phone case -->
                        <svg x-show="previewType === 'phone-case' && !colorImage" data-preview="phone-case" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="caseShade" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#fff" stop-opacity=".20"/>
                                    <stop offset="70%" stop-color="#000" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity=".16"/>
                                </linearGradient>
                            </defs>
                            <rect x="118" y="42" width="164" height="316" rx="36" :fill="colorHex" stroke="#00000055" stroke-width="5"/>
                            <rect x="128" y="52" width="144" height="296" rx="29" fill="url(#caseShade)" stroke="white" stroke-opacity=".32" stroke-width="2"/>
                            <rect x="136" y="62" width="72" height="82" rx="20" fill="#111827" fill-opacity=".78"/>
                            <circle cx="158" cy="84" r="12" fill="#4b5563" stroke="#d1d5db" stroke-width="3"/>
                            <circle cx="188" cy="118" r="12" fill="#4b5563" stroke="#d1d5db" stroke-width="3"/>
                            <circle cx="160" cy="116" r="5" fill="#111827"/>
                            <rect x="282" y="118" width="7" height="56" rx="3" fill="#111827" fill-opacity=".62"/>
                        </svg>

                        <!-- Vacuum tumbler -->
                        <svg x-show="previewType === 'tumbler' && !colorImage" data-preview="tumbler" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="tumblerShade" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#000" stop-opacity=".18"/>
                                    <stop offset="22%" stop-color="#fff" stop-opacity=".14"/>
                                    <stop offset="65%" stop-color="#fff" stop-opacity="0"/>
                                    <stop offset="100%" stop-color="#000" stop-opacity=".18"/>
                                </linearGradient>
                            </defs>
                            <rect x="145" y="48" width="110" height="38" rx="12" fill="#374151"/>
                            <rect x="155" y="36" width="90" height="28" rx="8" fill="#1f2937"/>
                            <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M130 82 Q200 68 270 82 L258 318 Q252 352 200 354 Q148 352 142 318 Z"/>
                            <path fill="url(#tumblerShade)" d="M130 82 Q200 68 270 82 L258 318 Q252 352 200 354 Q148 352 142 318 Z"/>
                            <ellipse cx="200" cy="82" rx="70" ry="16" :fill="colorHex" stroke="#00000055" stroke-width="3"/>
                            <ellipse cx="200" cy="82" rx="56" ry="9" fill="#111827" fill-opacity=".30"/>
                            <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M142 318 Q200 336 258 318"/>
                        </svg>

                        <!-- Bounding Box Indicator for Custom Print Area (Figma 102:2122) -->
                        <div
                            x-bind:class="previewType === 'shirt'
                                ? 'absolute inset-[20%_25%_18%_25%] rounded-xl border-2 border-dashed border-[#f26b45]/70 bg-orange-500/5'
                                : previewType === 'mug'
                                    ? 'absolute left-[25%] right-[25%] top-[34%] bottom-[20%] rounded-lg ' + (isLight ? 'border-[3px] border-dashed border-slate-900/85 bg-white/20 shadow-[0_0_0_1px_rgba(255,255,255,.85)]' : 'border-[3px] border-dashed border-white/95 bg-slate-950/10 shadow-[0_0_0_1px_rgba(15,23,42,.75)]')
                                    : previewType === 'tote'
                                        ? 'absolute left-[25%] right-[25%] top-[42%] bottom-[16%] rounded-lg ' + (isLight ? 'border-[3px] border-dashed border-slate-900/85 bg-white/20 shadow-[0_0_0_1px_rgba(255,255,255,.85)]' : 'border-[3px] border-dashed border-white/95 bg-slate-950/10 shadow-[0_0_0_1px_rgba(15,23,42,.75)]')
                                        : previewType === 'hoodie'
                                            ? 'absolute left-[31%] right-[31%] top-[38%] bottom-[35%] rounded-lg ' + (isLight ? 'border-[3px] border-dashed border-slate-900/85 bg-white/20 shadow-[0_0_0_1px_rgba(255,255,255,.85)]' : 'border-[3px] border-dashed border-white/95 bg-slate-950/10 shadow-[0_0_0_1px_rgba(15,23,42,.75)]')
                                            : previewType === 'phone-case'
                                                ? 'absolute left-[34%] right-[34%] top-[38%] bottom-[32%] rounded-lg ' + (isLight ? 'border-[3px] border-dashed border-slate-900/85 bg-white/20 shadow-[0_0_0_1px_rgba(255,255,255,.85)]' : 'border-[3px] border-dashed border-white/95 bg-slate-950/10 shadow-[0_0_0_1px_rgba(15,23,42,.75)]')
                                                : 'absolute left-[36%] right-[36%] top-[27%] bottom-[24%] rounded-lg ' + (isLight ? 'border-[3px] border-dashed border-slate-900/85 bg-white/20 shadow-[0_0_0_1px_rgba(255,255,255,.85)]' : 'border-[3px] border-dashed border-white/95 bg-slate-950/10 shadow-[0_0_0_1px_rgba(15,23,42,.75)]')"
                            class="flex flex-col items-center justify-center p-1.5 text-center pointer-events-none">
                            <span x-bind:class="previewType === 'shirt'
                                ? 'w-8 h-8 rounded-full bg-[#f26b45]/20 text-[#f26b45]'
                                : 'w-6 h-6 rounded-md bg-white/95 text-slate-900 shadow-sm ring-1 ring-slate-900/20'"
                                  class="flex items-center justify-center mb-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </span>
                            <span
                                x-text="previewType === 'shirt'
                                    ? 'Area Cetak A3'
                                    : previewType === 'mug'
                                        ? 'Area Cetak Muka'
                                        : previewType === 'tote'
                                            ? 'Area Cetak Bagian Depan'
                                            : previewType === 'hoodie'
                                                ? 'Area Cetak Torso'
                                                : previewType === 'phone-case'
                                                    ? 'Area Cetak Tengah'
                                                    : 'Area Cetak Badan'"
                                x-bind:class="previewType === 'shirt'
                                    ? 'text-[10px] text-[#a93715]'
                                    : 'text-[10px] text-slate-950 bg-white/95 px-1.5 py-0.5 rounded shadow-sm ring-1 ring-slate-900/10'"
                                class="font-extrabold tracking-wide uppercase"></span>
                            <span
                                x-text="previewType === 'shirt'
                                    ? 'Maksimal 32 x 48 cm'
                                    : previewType === 'mug'
                                        ? 'Pada muka mug'
                                        : previewType === 'tote'
                                            ? 'Pada depan tas'
                                            : previewType === 'hoodie'
                                                ? 'Di atas saku kanguru'
                                                : previewType === 'phone-case'
                                                    ? 'Jauh dari modul kamera'
                                                    : 'Di badan, jauh dari tutup dan alas'"
                                x-bind:class="previewType === 'shirt'
                                    ? 'text-[9px] text-slate-500'
                                    : 'text-[9px] text-slate-950 bg-white/90 px-1.5 rounded mt-0.5 shadow-sm'"
                                class="leading-tight"></span>
                        </div>
                    </div>

                    <!-- Side Toggle Button (Depan / Belakang) -->
                    <div x-show="previewType === 'shirt'" class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-md rounded-full p-1 shadow-md border border-slate-200 flex items-center gap-1 text-[11px] font-bold">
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
                        <span class="text-xs font-bold text-slate-800">{{ $product['material'] }}</span>
                    </div>
                    <div class="bg-white rounded-xl p-2 border border-slate-100 shadow-2xs">
                        <span class="block text-[10px] text-slate-400 uppercase font-bold">Teknik</span>
                        <span class="text-xs font-bold text-slate-800">{{ $product['print_technique'] }}</span>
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

                    <div class="flex items-baseline gap-2 flex-wrap">
                        <span class="text-[10px] font-bold text-[#8c716a] uppercase tracking-wider">Mulai</span>
                        <span class="text-2xl font-black text-[#f26b45]">{{ $product['price'] }}</span>
                        <span class="text-xs text-slate-400">/ pcs (Satuan)</span>
                        <span class="ml-auto inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold"
                              :class="stockBadgeClass">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            <span x-text="stockLabel"></span>
                        </span>
                    </div>

                    <p class="text-xs text-[#58413b] leading-relaxed">
                        {{ $product['description'] }}
                    </p>

                    <div x-show="isOutOfStock" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-[11px] font-semibold text-red-700">
                        Varian ini sedang habis. Pilih warna/ukuran lain atau kembali ke katalog.
                    </div>
                    <div x-show="!isOutOfStock && isLowStock" x-cloak class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] font-semibold text-amber-800">
                        Stok terbatas — <span x-text="availableStock"></span> pcs tersisa untuk pilihan ini.
                    </div>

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
                        <span class="text-xs font-bold text-[#191c1d]">Pilih Warna Produk:</span>
                        <span class="text-xs font-extrabold text-[#f26b45]" x-text="selectedColor">Putih</span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <template x-for="c in colors" :key="c.name">
                            <button type="button"
                                    @click="selectColor(c.name)"
                                    :title="isColorOut(c.name) ? c.name + ' — stok habis' : c.name"
                                    :disabled="isColorOut(c.name)"
                                    class="w-8 h-8 rounded-full border-2 transition-all flex items-center justify-center shadow-xs relative"
                                    :style="'background-color:' + c.hex"
                                    :class="[
                                        selectedColor === c.name ? 'border-[#f26b45] ring-2 ring-[#f26b45]/30' : 'border-slate-300',
                                        isColorOut(c.name) ? 'opacity-35 cursor-not-allowed' : ''
                                    ]">
                                <span x-show="isColorOut(c.name)" class="absolute inset-0 flex items-center justify-center text-[9px] font-black text-red-600">✕</span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Section - Size Selector (Figma 102:2104) -->
                <div x-show="previewType === 'shirt' || previewType === 'hoodie'"
                     class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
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
                        @foreach ($product['sizes'] as $size)
                            <button type="button"
                                    @click="selectedSize = '{{ $size }}'"
                                    :disabled="isSizeOut('{{ $size }}')"
                                    :class="[
                                        selectedSize === '{{ $size }}' ? 'border-[#f26b45] bg-[#fff6f3] text-[#f26b45] font-black' : 'border-slate-200 text-slate-700 bg-white',
                                        isSizeOut('{{ $size }}') ? 'opacity-35 line-through cursor-not-allowed' : ''
                                    ]"
                                    class="py-2 text-center rounded-xl border text-xs font-bold transition-all shadow-2xs">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tablet Inline Action Box -->
                <div class="hidden md:flex flex-col gap-2 mt-1">
                    <a :href="studioUrl"
                       @click="if (isOutOfStock) { $event.preventDefault(); }"
                       :class="isOutOfStock ? 'bg-slate-300 cursor-not-allowed shadow-none' : 'bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] shadow-lg shadow-orange-500/25'"
                       class="h-12 text-white font-bold text-sm rounded-xl flex items-center justify-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <span x-text="isOutOfStock ? 'Stok Habis — Pilih Varian Lain' : 'Mulai Desain Sekarang'"></span>
                    </a>
                </div>

            </div>

        </div>

        <!-- ══════════════════════════════════════════════════════════
             SECTION: Ulasan Pembeli (Product Reviews)
        ══════════════════════════════════════════════════════════ -->
        <div class="mt-5 flex flex-col gap-4"
             x-data="{ showReviewForm: false, hoverStar: 0, selectedRating: 0,
                        setRating(r){ this.selectedRating = r; } }">

            <!-- Header Row -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-black text-[#191c1d]">Ulasan Pembeli</h2>
                    @if($reviewStats['count'] > 0)
                        <span class="px-2 py-0.5 rounded-full bg-orange-100 text-[#a93715] text-[10px] font-black">
                            {{ number_format($reviewStats['avg'], 1) }} ★ · {{ $reviewStats['count'] }} ulasan
                        </span>
                    @endif
                </div>
                <button type="button" @click="showReviewForm = !showReviewForm"
                        class="text-xs font-bold text-[#f26b45] hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span x-text="showReviewForm ? 'Tutup' : 'Tulis Ulasan'"></span>
                </button>
            </div>

            @if(session('review_success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                    {{ session('review_success') }}
                </div>
            @endif

            <!-- Rating Summary Bar (shown when reviews exist) -->
            @if($reviewStats['count'] > 0)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <!-- Big average -->
                <div class="text-center shrink-0">
                    <div class="text-4xl font-black text-[#f26b45]">{{ number_format($reviewStats['avg'], 1) }}</div>
                    <div class="flex items-center justify-center gap-0.5 mt-1">
                        @for ($s = 1; $s <= 5; $s++)
                            <svg class="w-3.5 h-3.5 {{ $s <= round($reviewStats['avg']) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $reviewStats['count'] }} ulasan</div>
                </div>
                <!-- Distribution bars -->
                <div class="flex-1 space-y-1">
                    @foreach ([5,4,3,2,1] as $star)
                        @php
                            $cnt = $reviewStats['dist'][$star] ?? 0;
                            $pct = $reviewStats['count'] > 0 ? round($cnt / $reviewStats['count'] * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-1.5 text-[10px]">
                            <span class="text-slate-500 w-3 text-right">{{ $star }}</span>
                            <svg class="w-2.5 h-2.5 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full" style="width:{{ $pct }}%"></div>
                            </div>
                            <span class="text-slate-400 w-5">{{ $cnt }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Review Form (collapsed by default) -->
            <div x-show="showReviewForm" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                <form method="POST" action="{{ route('products.reviews.store', $product['slug']) }}"
                      class="space-y-3">
                    @csrf
                    <!-- Star picker -->
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1.5">Rating:</label>
                        <div class="flex items-center gap-1.5">
                            @for ($s = 1; $s <= 5; $s++)
                                <button type="button"
                                        @click="setRating({{ $s }})"
                                        @mouseenter="hoverStar = {{ $s }}"
                                        @mouseleave="hoverStar = 0"
                                        class="transition-transform hover:scale-110 focus:outline-none">
                                    <svg class="w-7 h-7 transition-colors"
                                         :class="(hoverStar || selectedRating) >= {{ $s }} ? 'text-amber-400' : 'text-slate-200'"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                            <input type="hidden" name="rating" :value="selectedRating">
                            <span class="text-xs text-slate-400 ml-1"
                                  x-text="['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus'][selectedRating] || 'Pilih bintang'"></span>
                        </div>
                    </div>
                    <!-- Name (guest only) -->
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Anda:</label>
                        <input type="text" name="guest_name" placeholder="Misal: Budi S."
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                    <!-- Comment -->
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Komentar (Opsional):</label>
                        <textarea name="comment" rows="3"
                                  placeholder="Bagikan pengalaman Anda menggunakan produk ini..."
                                  class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] resize-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showReviewForm = false"
                                class="px-4 py-2 border border-slate-200 text-xs font-bold rounded-lg text-slate-600">Batal</button>
                        <button type="submit" :disabled="selectedRating === 0"
                                class="px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-lg shadow-sm disabled:opacity-40 disabled:cursor-not-allowed">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Reviews List -->
            @forelse($reviews as $review)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-[#f26b45] font-black text-xs flex items-center justify-center shrink-0">
                                {{ mb_strtoupper(mb_substr($review->reviewer_name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#191c1d]">{{ $review->reviewer_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $review->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-0.5 shrink-0">
                            @for ($s = 1; $s <= 5; $s++)
                                <svg class="w-3 h-3 {{ $s <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="text-[10px] font-bold text-slate-500 ml-0.5">{{ $review->rating }}/5</span>
                        </div>
                    </div>
                    @if($review->comment)
                        <p class="text-xs text-[#58413b] leading-relaxed">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 text-center">
                    <div class="text-2xl mb-2">⭐</div>
                    <p class="text-xs font-semibold text-slate-500">Belum ada ulasan untuk produk ini.</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Jadilah yang pertama memberikan ulasan!</p>
                    <button type="button" @click="showReviewForm = true"
                            class="mt-3 px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-xl shadow-sm">
                        Tulis Ulasan Pertama
                    </button>
                </div>
            @endforelse
        </div>

        <!-- ══════════════════════════════════════════════════════════
             SECTION: Pertanyaan Produk (Q&A)
        ══════════════════════════════════════════════════════════ -->
        <div class="mt-5 mb-4 flex flex-col gap-4"
             x-data="{ showQuestionForm: false }">

            <!-- Header Row -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-black text-[#191c1d]">Pertanyaan &amp; Jawaban</h2>
                    @if($questions->count() > 0)
                        <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-black">
                            {{ $questions->count() }} pertanyaan
                        </span>
                    @endif
                </div>
                <button type="button" @click="showQuestionForm = !showQuestionForm"
                        class="text-xs font-bold text-[#f26b45] hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span x-text="showQuestionForm ? 'Tutup' : 'Ajukan Pertanyaan'"></span>
                </button>
            </div>

            @if(session('question_success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                    {{ session('question_success') }}
                </div>
            @endif

            <!-- Question Form (collapsed by default) -->
            <div x-show="showQuestionForm" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                <form method="POST" action="{{ route('products.questions.store', $product['slug']) }}"
                      class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Anda:</label>
                        <input type="text" name="guest_name" placeholder="Misal: Andi P."
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Pertanyaan Anda: <span class="text-red-500">*</span></label>
                        <textarea name="question" rows="3" required minlength="10"
                                  placeholder="Misal: Apakah bahan kaos ini cocok untuk sablon full color? Bagaimana ketebalan kainnya?"
                                  class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] resize-none"></textarea>
                        <p class="text-[10px] text-slate-400 mt-0.5">Minimal 10 karakter. Tim kami akan menjawab dalam 1×24 jam.</p>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showQuestionForm = false"
                                class="px-4 py-2 border border-slate-200 text-xs font-bold rounded-lg text-slate-600">Batal</button>
                        <button type="submit"
                                class="px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-lg shadow-sm">
                            Kirim Pertanyaan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Questions List -->
            @forelse($questions as $q)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <!-- Question -->
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">
                            T
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-xs font-bold text-[#191c1d]">{{ $q->asker_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $q->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-[#58413b] leading-relaxed mt-0.5">{{ $q->question }}</p>
                        </div>
                    </div>
                    <!-- Answer -->
                    @if($q->is_answered && $q->answer)
                        <div class="ml-9 flex items-start gap-2.5 bg-orange-50/60 rounded-xl p-3 border-l-2 border-[#f26b45]">
                            <div class="w-7 h-7 rounded-full bg-[#ffdbd1] text-[#a93715] font-black text-xs flex items-center justify-center shrink-0">
                                J
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-black text-[#a93715] uppercase tracking-wide">Tim Ciptaloka</span>
                                </div>
                                <p class="text-xs text-[#58413b] leading-relaxed mt-0.5">{{ $q->answer }}</p>
                            </div>
                        </div>
                    @else
                        <div class="ml-9 flex items-center gap-2 text-[11px] text-slate-400 italic">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Menunggu jawaban dari tim kami…</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 text-center">
                    <div class="text-2xl mb-2">💬</div>
                    <p class="text-xs font-semibold text-slate-500">Belum ada pertanyaan untuk produk ini.</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Punya pertanyaan? Tanyakan sekarang!</p>
                    <button type="button" @click="showQuestionForm = true"
                            class="mt-3 px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-xl shadow-sm">
                        Ajukan Pertanyaan Pertama
                    </button>
                </div>
            @endforelse
        </div>

        <!-- Size Chart Modal -->
        <x-modal name="showSizeChartModal" title="Panduan Ukuran Apparel">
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
            <x-sticky-dock total="{{ $product['price'] }}"
                           originalTotal=""
                           discountBadge="Garansi 100% Retur"
                           btnText="Mulai Desain"
                           btnHref="{{ route('studio', ['product' => $product['slug']]) }}"
                           btnHrefDynamic="window.productStudioUrl()" />
        </div>
    @endsection

</x-layouts.app>