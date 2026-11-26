<x-layouts.app title="Studio Desain Online">

    <!-- Top Navigation Bar -->
    <x-navbar variant="subpage" title="Studio Desain" :backUrl="route('products.show', ['slug' => 'kaos-redmango'])" />

    <div class="px-4 py-3 flex-1 pb-28 md:pb-8"
         x-data="{
             activeTool: 'gambar', // 'teks' | 'gambar' | 'clipart' | 'warna'
             canvasText: 'KREASI SPESIAL',
             textColor: '#f26b45',
             zoomLevel: 100,
             artworkPosition: { x: 0, y: 0, scale: 1, rotation: 0 },
             isDragging: false,
             rotateArtwork() {
                 this.artworkPosition.rotation = (this.artworkPosition.rotation + 45) % 360;
             },
             resetArtwork() {
                 this.artworkPosition = { x: 0, y: 0, scale: 1, rotation: 0 };
             }
         }">

        <!-- Contextual Product Info Bar (Figma 102:1560) -->
        <div class="bg-white rounded-xl p-3 shadow-xs border border-slate-100 flex items-center justify-between mb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-700">
                    <svg class="w-5 h-5 text-[#f26b45]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-bold text-[#191c1d] truncate">Kaos RedMango</span>
                        <span class="px-1.5 py-0.2 rounded-full bg-[#d1e4ff] text-[#001d35] text-[10px] font-bold">
                            Putih · L
                        </span>
                    </div>
                    <p class="text-[11px] text-[#58413b]">Cotton Combed 30s Reaktif</p>
                </div>
            </div>

            <div class="flex items-center gap-1.5">
                <button type="button" 
                        @click="alert('Draft tersimpan di akun Anda!')" 
                        class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 flex items-center gap-1 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    <span>Draft</span>
                </button>
            </div>
        </div>

        <!-- Responsive Split Grid: Mobile 1 Col, Tablet 2 Cols (7/5 split) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            
            <!-- LEFT COLUMN (Mobile Full / Tablet 7 cols): Canvas Stage & Interactive Tool Controls -->
            <div class="md:col-span-7 flex flex-col gap-3">
                
                <!-- Main Interactive Canvas Viewport (Figma 102:1582) -->
                <div class="aspect-[4/5] bg-white rounded-2xl shadow-sm border border-slate-200 relative overflow-hidden flex items-center justify-center select-none">
                    
                    <!-- Quality Indicator Pill (Figma 102:1619) -->
                    <div class="absolute top-3 left-3 bg-white/90 backdrop-blur px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1.5 z-20 border border-slate-100">
                        <span class="w-2 h-2 rounded-full bg-[#006972] animate-pulse"></span>
                        <span class="text-[10px] font-bold text-[#006972] tracking-wide">300 DPI Siap Cetak</span>
                    </div>

                    <!-- Side Switch (Figma 102:1632) -->
                    <div class="absolute top-3 right-3 bg-slate-900/70 backdrop-blur text-white px-2.5 py-1 rounded-full text-[10px] font-bold z-20">
                        Sisi Depan
                    </div>

                    <!-- Kaos Mockup Background -->
                    <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=600&auto=format&fit=crop&q=80" 
                         alt="Base T-Shirt" 
                         class="w-full h-full object-contain pointer-events-none opacity-95">

                    <!-- Interactive Artwork Stage Overlay -->
                    <div class="absolute inset-[22%_24%_20%_24%] border-2 border-dashed border-[#f26b45] rounded-xl flex items-center justify-center overflow-hidden bg-orange-500/5">
                        <div class="relative cursor-move p-2"
                             :style="`transform: rotate(${artworkPosition.rotation}deg) scale(${artworkPosition.scale});`">
                            <!-- Render Dynamic Text or Uploaded Artwork -->
                            <span class="text-base font-black tracking-wider uppercase drop-shadow-sm select-none"
                                  :style="`color: ${textColor};`"
                                  x-text="canvasText">
                                KREASI SPESIAL
                            </span>
                        </div>
                    </div>

                    <!-- Canvas Floating Quick Actions (Figma 102:1645) -->
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white/95 backdrop-blur-md rounded-full px-3 py-1.5 shadow-lg border border-slate-200 flex items-center gap-3 z-20">
                        <button type="button" @click="rotateArtwork()" class="p-1 hover:text-[#f26b45] transition-colors" title="Putar 45°">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <span class="text-slate-300">|</span>
                        <button type="button" @click="artworkPosition.scale = Math.min(2, artworkPosition.scale + 0.1)" class="p-1 hover:text-[#f26b45]" title="Perbesar">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </button>
                        <button type="button" @click="artworkPosition.scale = Math.max(0.5, artworkPosition.scale - 0.1)" class="p-1 hover:text-[#f26b45]" title="Perkecil">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                            </svg>
                        </button>
                        <span class="text-slate-300">|</span>
                        <button type="button" @click="resetArtwork()" class="p-1 hover:text-red-500" title="Reset">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>

                </div>

            </div>

            <!-- RIGHT COLUMN (Mobile Full / Tablet 5 cols): Design Toolbox & Final Review -->
            <div class="md:col-span-5 flex flex-col gap-3.5">
                
                <!-- Studio Tool Tabs (Figma 102:1662) -->
                <div class="bg-white rounded-2xl p-2 shadow-xs border border-slate-100 grid grid-cols-4 gap-1 text-center">
                    <button type="button" 
                            @click="activeTool = 'gambar'" 
                            :class="activeTool === 'gambar' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                            class="py-2 rounded-xl text-xs flex flex-col items-center gap-1 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-[10px]">Gambar</span>
                    </button>
                    <button type="button" 
                            @click="activeTool = 'teks'" 
                            :class="activeTool === 'teks' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                            class="py-2 rounded-xl text-xs flex flex-col items-center gap-1 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 5v14m0 0H7m2 0h2m4-4h6m-3 0v4m0 0h-1.5m1.5 0h1.5" />
                        </svg>
                        <span class="text-[10px]">Teks</span>
                    </button>
                    <button type="button" 
                            @click="activeTool = 'clipart'" 
                            :class="activeTool === 'clipart' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                            class="py-2 rounded-xl text-xs flex flex-col items-center gap-1 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-[10px]">Clipart</span>
                    </button>
                    <button type="button" 
                            @click="activeTool = 'warna'" 
                            :class="activeTool === 'warna' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                            class="py-2 rounded-xl text-xs flex flex-col items-center gap-1 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                        <span class="text-[10px]">Warna</span>
                    </button>
                </div>

                <!-- Active Tool Panel Content -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    
                    <!-- Panel: GAMBAR -->
                    <div x-show="activeTool === 'gambar'" class="space-y-3">
                        <div class="border-2 border-dashed border-orange-200 rounded-xl p-4 text-center bg-orange-50/40">
                            <svg class="w-8 h-8 text-[#f26b45] mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span class="text-xs font-bold text-[#191c1d] block">Upload Gambar / Foto</span>
                            <span class="text-[10px] text-slate-500 block mt-0.5">Format PNG, JPG, PDF (Maks. 25MB)</span>
                            <button type="button" 
                                    @click="alert('Pilih file gambar beresolusi tinggi untuk hasil cetak tajam.')" 
                                    class="mt-2 px-3 py-1.5 rounded-lg bg-[#f26b45] text-white text-xs font-bold shadow-xs">
                                Pilih File
                            </button>
                        </div>
                    </div>

                    <!-- Panel: TEKS -->
                    <div x-show="activeTool === 'teks'" class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Teks Kustom:</label>
                            <input type="text" 
                                   x-model="canvasText" 
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-200 focus:border-[#f26b45] focus:ring-1 focus:ring-[#f26b45] outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Pilih Warna Tulisan:</label>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="textColor = '#f26b45'" class="w-6 h-6 rounded-full bg-[#f26b45] border border-white shadow-xs"></button>
                                <button type="button" @click="textColor = '#191c1d'" class="w-6 h-6 rounded-full bg-[#191c1d] border border-white shadow-xs"></button>
                                <button type="button" @click="textColor = '#006972'" class="w-6 h-6 rounded-full bg-[#006972] border border-white shadow-xs"></button>
                                <button type="button" @click="textColor = '#ffffff'" class="w-6 h-6 rounded-full bg-white border border-slate-300 shadow-xs"></button>
                                <button type="button" @click="textColor = '#b45309'" class="w-6 h-6 rounded-full bg-[#b45309] border border-white shadow-xs"></button>
                            </div>
                        </div>
                    </div>

                    <!-- Panel: CLIPART -->
                    <div x-show="activeTool === 'clipart'" class="space-y-2">
                        <span class="text-xs font-bold text-[#191c1d]">Koleksi Stiker & Clipart:</span>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" @click="canvasText = '⚡ CIPTA ⚡'" class="p-2 border rounded-lg text-center hover:bg-orange-50 font-black text-xs">⚡</button>
                            <button type="button" @click="canvasText = '🔥 FIRE 🔥'" class="p-2 border rounded-lg text-center hover:bg-orange-50 font-black text-xs">🔥</button>
                            <button type="button" @click="canvasText = '★ STAR ★'" class="p-2 border rounded-lg text-center hover:bg-orange-50 font-black text-xs">★</button>
                            <button type="button" @click="canvasText = '♥ LOVE ♥'" class="p-2 border rounded-lg text-center hover:bg-orange-50 font-black text-xs">♥</button>
                        </div>
                    </div>

                    <!-- Panel: WARNA -->
                    <div x-show="activeTool === 'warna'" class="space-y-2">
                        <span class="text-xs font-bold text-[#191c1d]">Warna Dasar Kaos:</span>
                        <p class="text-xs text-slate-600">Putih (Cotton Combed 30s Reaktif)</p>
                    </div>

                </div>

                <!-- Tablet Inline Proceed Button -->
                <div class="hidden md:flex flex-col gap-2">
                    <a href="{{ route('studio.preview') }}" 
                       class="h-12 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-sm rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                        <span>Lanjut ke Pratinjau 3D</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

            </div>

        </div>

    </div>

    <!-- Mobile Sticky Bottom Bar (Hidden on Tablet) -->
    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp59.000" 
                           originalTotal="" 
                           discountBadge="300 DPI Siap Cetak" 
                           btnText="Pratinjau Desain" 
                           :btnHref="route('studio.preview')" />
        </div>
    @endsection

</x-layouts.app>
