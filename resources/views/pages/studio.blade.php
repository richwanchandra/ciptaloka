<x-layouts.app title="Studio Desain Online">
    <x-navbar variant="subpage" title="Studio Desain" :backUrl="route('products.show', ['slug' => $productSlug])" />

    <form id="studio-save-form" method="POST" action="{{ route('studio.save') }}" enctype="multipart/form-data"
          class="px-4 py-3 flex-1 pb-28 md:pb-8"
         x-data="{
             activeTool: 'gambar',
             canvasText: '',
             clipart: '',
             uploadedImage: '',
             textColor: '#f26b45',
             artworkPosition: { scale: 1, rotation: 0 },
             selectedColor: {{ Js::from($selectedColor) }},
             selectedSize: {{ Js::from($selectedSize) }},
             variantOptions: {{ Js::from($product->variants->map(fn ($variant) => ['id' => $variant->id, 'color' => $variant->color_name, 'size' => $variant->size])->values()) }},
             colors: {{ Js::from($colors) }},
             previewType: {{ Js::from($previewType) }},
             get activeSwatch() { return this.colors.find(c => c.name === this.selectedColor) || this.colors[0] || {}; },
             get colorHex() { return this.activeSwatch.hex || '#ffffff'; },
             get isLight() { const h=this.colorHex.replace('#',''); const r=parseInt(h.substr(0,2),16),g=parseInt(h.substr(2,2),16),b=parseInt(h.substr(4,2),16); return (r*299+g*587+b*114)/1000 > 186; },
             get variantId() {
                 const hasSize = ['shirt', 'hoodie'].includes(this.previewType);
                 const variant = this.variantOptions.find(option => option.color === this.selectedColor && (!hasSize || option.size === this.selectedSize));
                 return variant ? variant.id : null;
             },
             rotateArtwork() { this.artworkPosition.rotation = (this.artworkPosition.rotation + 45) % 360; },
             resetArtwork() { this.artworkPosition = { scale: 1, rotation: 0 }; }
         }">
        @csrf
        <input type="hidden" name="product" value="{{ $productSlug }}">
        <input type="hidden" name="variant_id" :value="variantId">
        <input type="hidden" name="custom_text" :value="canvasText">
        <input type="hidden" name="text_color" :value="textColor">
        <input type="hidden" name="clipart" :value="clipart">
        <input type="hidden" name="rotation" :value="artworkPosition.rotation">
        <input type="hidden" name="scale" :value="artworkPosition.scale">

        <div class="bg-white rounded-xl p-3 shadow-xs border border-slate-100 flex items-center justify-between mb-3">
            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-[#191c1d] truncate">{{ $productName }}</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-[#d1e4ff] text-[#001d35] text-[10px] font-bold" x-text="selectedColor"></span>
                </div>
                <p class="text-[11px] text-[#58413b]">{{ $productSpec }}</p>
            </div>
            <button type="button" @click="alert('Draft tersimpan di akun Anda!')" class="px-2.5 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-700">Draft</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            <div class="md:col-span-7 flex flex-col gap-3">
                <div class="aspect-[4/5] bg-white rounded-2xl shadow-sm border border-slate-200 relative overflow-hidden flex items-center justify-center select-none" data-studio-preview="{{ $previewType }}">
                    <div class="absolute top-3 left-3 bg-white/90 px-2.5 py-1 rounded-full border border-slate-100 z-20">
                        <span class="text-[10px] font-bold text-[#006972]">300 DPI Siap Cetak</span>
                    </div>
                    <div class="absolute top-3 right-3 bg-slate-900/70 text-white px-2.5 py-1 rounded-full text-[10px] font-bold z-20" data-safe-side="{{ $safeArea['side'] }}">{{ $safeArea['side'] }}</div>

                    <svg x-show="previewType === 'shirt'" data-preview="shirt" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <path :fill="colorHex" stroke="#00000033" stroke-width="2" d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 Q112 352 122 352 L278 352 Q288 352 288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
                        <path fill="#000" fill-opacity=".06" d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 L278 352 L288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
                    </svg>
                    <svg x-show="previewType === 'mug'" data-preview="mug" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <ellipse cx="200" cy="96" rx="112" ry="28" fill="#d9dde2" stroke="#1f2937" stroke-opacity=".35" stroke-width="3"/>
                        <ellipse cx="200" cy="94" rx="92" ry="18" :fill="colorHex" stroke="#1f2937" stroke-opacity=".22" stroke-width="3"/>
                        <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M88 112 C88 100 96 96 112 96 L288 96 C304 96 312 100 312 112 L300 304 C298 332 278 344 200 344 C122 344 102 332 100 304 Z"/>
                        <path fill="none" stroke="#00000055" stroke-width="18" d="M308 144 C388 144 388 282 308 282"/>
                    </svg>
                    <svg x-show="previewType === 'tote'" data-preview="tote" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <path fill="none" :stroke="isLight ? '#64748b' : '#d1d5db'" stroke-width="14" d="M145 156 C145 72 255 72 255 156"/>
                        <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M82 142 Q200 126 318 142 L300 344 Q200 358 100 344 Z"/>
                    </svg>
                    <svg x-show="previewType === 'hoodie'" data-preview="hoodie" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L282 112 L338 154 L306 214 L278 198 L286 342 Q200 358 114 342 L122 198 L94 214 L62 154 L118 112 Z"/>
                        <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L232 132 Q200 148 168 132 Z"/>
                        <path fill="none" :stroke="isLight ? '#94a3b8' : '#ffffff55'" stroke-width="3" d="M200 132 L200 274"/>
                    </svg>
                    <svg x-show="previewType === 'phone-case'" data-preview="phone-case" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <rect x="118" y="42" width="164" height="316" rx="36" :fill="colorHex" stroke="#00000055" stroke-width="5"/>
                        <rect x="136" y="62" width="72" height="82" rx="20" fill="#111827" fill-opacity=".78"/>
                        <circle cx="158" cy="84" r="12" fill="#4b5563" stroke="#d1d5db" stroke-width="3"/>
                        <circle cx="188" cy="118" r="12" fill="#4b5563" stroke="#d1d5db" stroke-width="3"/>
                    </svg>
                    <svg x-show="previewType === 'tumbler'" data-preview="tumbler" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <rect x="145" y="48" width="110" height="38" rx="12" fill="#374151"/>
                        <rect x="155" y="36" width="90" height="28" rx="8" fill="#1f2937"/>
                        <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M130 82 Q200 68 270 82 L258 318 Q252 352 200 354 Q148 352 142 318 Z"/>
                        <ellipse cx="200" cy="82" rx="70" ry="16" :fill="colorHex" stroke="#00000055" stroke-width="3"/>
                    </svg>

                    <div class="{{ $safeArea['classes'] }} border-2 border-dashed border-[#f26b45] flex items-center justify-center overflow-hidden bg-orange-500/5 z-10"
                         data-safe-area="{{ $previewType }}"
                         data-safe-label="{{ $safeArea['label'] }}">
                        <div class="relative flex h-full w-full cursor-move flex-col items-center justify-center gap-1 p-2"
                             :style="`transform: rotate(${artworkPosition.rotation}deg) scale(${artworkPosition.scale});`">
                            <span x-show="canvasText.trim()" class="max-w-full break-words text-base font-black tracking-wider uppercase drop-shadow-sm select-none" :style="`color: ${textColor};`" x-text="canvasText"></span>
                            <img x-show="uploadedImage" :src="uploadedImage" alt="Gambar unggahan" class="max-h-[55%] max-w-[82%] w-full object-contain">
                            <span x-show="clipart" x-text="clipart" class="block text-xl text-center" :style="`color: ${textColor};`"></span>
                            <span x-show="!canvasText.trim() && !clipart && !uploadedImage" class="max-w-[90%] text-center text-[10px] font-semibold text-slate-500">
                                Area cetak kosong · tambahkan teks, gambar, atau clipart
                            </span>
                        </div>
                        <span class="absolute bottom-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded bg-white/95 px-1.5 py-0.5 text-[8px] font-bold text-slate-800 shadow-sm">{{ $safeArea['label'] }}</span>
                    </div>
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white/95 rounded-full px-3 py-1.5 shadow-lg border border-slate-200 flex items-center gap-3 z-20">
                        <button type="button" @click="rotateArtwork()" title="Putar">↻</button>
                        <button type="button" @click="artworkPosition.scale = Math.min(2, artworkPosition.scale + 0.1)" title="Perbesar">＋</button>
                        <button type="button" @click="artworkPosition.scale = Math.max(0.5, artworkPosition.scale - 0.1)" title="Perkecil">−</button>
                        <button type="button" @click="resetArtwork()" title="Reset">Reset</button>
                    </div>
                </div>
            </div>

            <div class="md:col-span-5 flex flex-col gap-3.5">
                <div class="bg-white rounded-2xl p-2 shadow-xs border border-slate-100 grid grid-cols-3 gap-1 text-center">
                    @foreach ([['gambar','Gambar'],['teks','Teks'],['clipart','Clipart']] as [$key, $label])
                        <button type="button" @click="activeTool = '{{ $key }}'"
                                :class="activeTool === '{{ $key }}' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                                class="py-2 rounded-xl text-xs transition-all">{{ $label }}</button>
                    @endforeach
                </div>
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div x-show="activeTool === 'gambar'" class="border-2 border-dashed border-orange-200 rounded-xl p-4 text-center bg-orange-50/40">
                        <span class="text-xs font-bold text-[#191c1d] block">Upload Gambar / Foto</span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">PNG atau JPG, maks. 25MB</span>
                        <input type="file" name="uploaded_image" accept="image/jpeg,image/png,image/webp"
                               @change="uploadedImage = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : ''"
                               class="mt-2 block w-full text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-[#f26b45] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                        @error('uploaded_image')
                            <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                        @if(session('error'))
                            <p class="mt-2 text-xs font-bold text-red-600">{{ session('error') }}</p>
                        @endif
                    </div>
                    <div x-show="activeTool === 'teks'" class="space-y-3">
                        <label class="block text-xs font-bold">Teks Kustom:</label>
                        <input type="text" x-model="canvasText" class="w-full text-xs p-2.5 rounded-xl border border-slate-200">
                        <div class="flex gap-2">
                            @foreach (['#f26b45','#191c1d','#006972','#ffffff','#b45309'] as $hex)
                                <button type="button" @click="textColor = '{{ $hex }}'" class="w-6 h-6 rounded-full border border-slate-300" style="background:{{ $hex }}"></button>
                            @endforeach
                        </div>
                    </div>
                    <div x-show="activeTool === 'clipart'" class="grid grid-cols-4 gap-2">
                        @foreach (['⚡','🔥','★','♥'] as $clip)
                            <button type="button" @click="clipart = '{{ $clip }}'" class="p-2 border rounded-lg text-center">{{ $clip }}</button>
                        @endforeach
                    </div>
                    @if (in_array($previewType, ['shirt','hoodie'], true))
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-xs font-bold block mb-2">Ukuran:</span>
                            <div class="grid grid-cols-5 gap-2">
                                @foreach ($sizes as $size)
                                    <button type="button" @click="selectedSize = '{{ $size }}'" :class="selectedSize === '{{ $size }}' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200'" class="py-2 rounded-lg border text-xs font-bold">{{ $size }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <button type="submit" class="hidden md:flex h-12 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-lg items-center justify-center">
                    Lanjut ke Pratinjau 3D →
                </button>
            </div>
        </div>
    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="{{ $product->formatted_price }}" originalTotal="" discountBadge="{{ $printArea }}" btnText="Pratinjau Desain" btnType="submit" form="studio-save-form" />
        </div>
    @endsection
</x-layouts.app>
