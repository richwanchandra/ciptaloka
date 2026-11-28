<x-layouts.app title="Studio Desain Online">
    <x-navbar variant="subpage" title="Studio Desain" :backUrl="route('products.show', ['slug' => $productSlug])" />

    <form id="studio-save-form" x-ref="saveForm" method="POST" action="{{ route('studio.save') }}" enctype="multipart/form-data"
          @studio-submit-preview.window="prepareCompositeAndSubmit('preview')"
          @studio-submit-cart.window="prepareCompositeAndSubmit('cart')"
          class="px-4 py-3 flex-1 pb-28 md:pb-8"
          x-data="{
              activeTool: 'gambar',
              canvasText: '',
              textColor: '#f26b45',
              fontFamily: 'Inter',
              clipart: '',
              selectedAssetId: null,
              selectedAssetUrl: '',
              uploadedImage: '',
              uploadError: '',
              failedAssets: {},
              cropRatio: 'free',
              customizationNotes: '',
              artworkPosition: { x: 50, y: 50, scale: 1, rotation: 0 },
              selectedColor: {{ Js::from($selectedColor) }},
              selectedSize: {{ Js::from($selectedSize) }},
              printSides: {{ Js::from($printSides) }},
              activeSideIndex: 0,
              variantOptions: {{ Js::from($product->variants->map(fn ($v) => ['id' => $v->id, 'color' => $v->color_name, 'size' => $v->size])->values()) }},
              colors: {{ Js::from($colors) }},
              deviceModels: {{ Js::from($deviceModels) }},
              selectedBrand: '',
              selectedDeviceId: {{ Js::from($selectedDeviceId) }},
              assetCategories: {{ Js::from($assetCategories) }},
              activeAssetCatId: {{ Js::from($assetCategories[0]['id'] ?? null) }},
              previewType: {{ Js::from($previewType) }},
              requiresDeviceModel: {{ Js::from($requiresDeviceModel) }},
              isSubmitting: false,

              init() {
                  if (this.deviceModels.length) {
                      const match = this.deviceModels.find(d => d.id == this.selectedDeviceId) || this.deviceModels[0];
                      this.selectedDeviceId = match.id;
                      this.selectedBrand = match.brand;
                  }
                  const saved = localStorage.getItem('studio_draft_' + {{ Js::from($productSlug) }});
                  if (saved) {
                      try {
                          const d = JSON.parse(saved);
                          if (d.canvasText) this.canvasText = d.canvasText;
                          if (d.textColor) this.textColor = d.textColor;
                          if (d.fontFamily) this.fontFamily = d.fontFamily;
                          if (d.customizationNotes) this.customizationNotes = d.customizationNotes;
                      } catch (e) {}
                  }
                  this.$watch('canvasText', () => this.saveDraft());
                  this.$watch('textColor', () => this.saveDraft());
                  this.$watch('fontFamily', () => this.saveDraft());
              },
              saveDraft() {
                  localStorage.setItem('studio_draft_' + {{ Js::from($productSlug) }}, JSON.stringify({
                      canvasText: this.canvasText,
                      textColor: this.textColor,
                      fontFamily: this.fontFamily,
                      customizationNotes: this.customizationNotes
                  }));
              },
              get activeSide() {
                  return this.printSides[this.activeSideIndex] || {
                      id: null, side_key: 'depan', label: 'Area Cetak',
                      area_top_pct: 20, area_left_pct: 25, area_width_pct: 50, area_height_pct: 60,
                      min_image_width_px: 300, min_image_height_px: 300, max_file_size_kb: 25600
                  };
              },
              get brands() {
                  return [...new Set(this.deviceModels.map(d => d.brand))];
              },
              get filteredDevices() {
                  return this.selectedBrand ? this.deviceModels.filter(d => d.brand === this.selectedBrand) : this.deviceModels;
              },
              get selectedDevice() {
                  return this.deviceModels.find(d => d.id == this.selectedDeviceId) || null;
              },
              get activeAssetList() {
                  const cat = this.assetCategories.find(c => c.id == this.activeAssetCatId) || this.assetCategories[0];
                  return cat ? cat.assets : [];
              },
              get activeSwatch() { return this.colors.find(c => c.name === this.selectedColor) || this.colors[0] || {}; },
              get colorHex() { return this.activeSwatch.hex || '#ffffff'; },
              get isLight() { const h=this.colorHex.replace('#',''); const r=parseInt(h.substr(0,2),16),g=parseInt(h.substr(2,2),16),b=parseInt(h.substr(4,2),16); return (r*299+g*587+b*114)/1000 > 186; },
              get variantId() {
                  const hasSize = ['shirt', 'hoodie'].includes(this.previewType);
                  const variant = this.variantOptions.find(option => option.color === this.selectedColor && (!hasSize || option.size === this.selectedSize));
                  return variant ? variant.id : '';
              },
              onBrandChange() {
                  const list = this.filteredDevices;
                  if (list.length) this.selectedDeviceId = list[0].id;
              },
              handleUpload(event) {
                  this.uploadError = '';
                  const file = event.target.files[0];
                  if (!file) { this.uploadedImage = ''; return; }
                  const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                  if (!allowed.includes(file.type)) {
                      this.uploadError = 'Format file harus JPG, PNG, atau WEBP.';
                      event.target.value = '';
                      return;
                  }
                  if (file.size > (this.activeSide.max_file_size_kb || 25600) * 1024) {
                      this.uploadError = 'Ukuran file melebihi batas maksimum.';
                      event.target.value = '';
                      return;
                  }
                  const url = URL.createObjectURL(file);
                  const img = new Image();
                  img.onload = () => {
                      const minW = this.activeSide.min_image_width_px || 300;
                      const minH = this.activeSide.min_image_height_px || 300;
                      if (img.naturalWidth < minW || img.naturalHeight < minH) {
                          this.uploadError = `Resolusi (${img.naturalWidth}×${img.naturalHeight}px) di bawah standar cetak (${minW}×${minH}px).`;
                          event.target.value = '';
                          this.uploadedImage = '';
                          return;
                      }
                      this.uploadedImage = url;
                  };
                  img.onerror = () => {
                      this.uploadError = 'Gambar tidak valid atau rusak.';
                      event.target.value = '';
                  };
                  img.src = url;
              },
              selectAsset(asset) {
                  this.selectedAssetId = asset.id;
                  this.selectedAssetUrl = asset.file_url;
                  this.clipart = asset.title;
              },
              clearAsset() {
                  this.selectedAssetId = null;
                  this.selectedAssetUrl = '';
                  this.clipart = '';
              },
              rotateArtwork() { this.artworkPosition.rotation = (this.artworkPosition.rotation + 45) % 360; },
              nudge(dx, dy) {
                  this.artworkPosition.x = Math.min(85, Math.max(15, this.artworkPosition.x + dx));
                  this.artworkPosition.y = Math.min(85, Math.max(15, this.artworkPosition.y + dy));
              },
              resetArtwork() { this.artworkPosition = { x: 50, y: 50, scale: 1, rotation: 0 }; this.cropRatio = 'free'; },
              async prepareCompositeAndSubmit(actionType) {
                  this.$refs.submitActionInput.value = actionType;
                  if (this.requiresDeviceModel && !this.selectedDeviceId) {
                      this.uploadError = 'Pilih merek dan tipe HP terlebih dahulu.';
                      return;
                  }
                  if (this.uploadError) {
                      return;
                  }
                  this.isSubmitting = true;
                  try {
                      const dataUrl = await Promise.race([
                          this.renderCanvasPreview(),
                          new Promise((resolve) => setTimeout(() => resolve(''), 1500))
                      ]);
                      this.$refs.previewDataUrlInput.value = dataUrl || '';
                  } catch (e) {
                      this.$refs.previewDataUrlInput.value = '';
                  }
                  const form = this.$refs.saveForm || document.getElementById('studio-save-form');
                  HTMLFormElement.prototype.submit.call(form);
              },
              loadImg(src) {
                  return new Promise((resolve, reject) => {
                      const i = new Image();
                      if (/^https?:\/\//i.test(src) && !src.startsWith(window.location.origin)) {
                          i.crossOrigin = 'anonymous';
                      }
                      i.onload = () => resolve(i);
                      i.onerror = reject;
                      i.src = src;
                  });
              },
              async renderCanvasPreview() {
                  const canvas = document.createElement('canvas');
                  canvas.width = 600;
                  canvas.height = 720;
                  const ctx = canvas.getContext('2d');
                  ctx.fillStyle = this.colorHex;
                  ctx.fillRect(0, 0, canvas.width, canvas.height);

                  const cx = (this.artworkPosition.x / 100) * canvas.width;
                  const cy = (this.artworkPosition.y / 100) * canvas.height;
                  ctx.save();
                  ctx.translate(cx, cy);
                  ctx.rotate((this.artworkPosition.rotation * Math.PI) / 180);
                  ctx.scale(this.artworkPosition.scale, this.artworkPosition.scale);

                  if (this.uploadedImage) {
                      const img = await this.loadImg(this.uploadedImage);
                      const maxW = 320, maxH = 320;
                      const ratio = Math.min(maxW / img.width, maxH / img.height);
                      const w = img.width * ratio, h = img.height * ratio;
                      ctx.drawImage(img, -w / 2, -h / 2, w, h);
                  }
                  if (this.selectedAssetUrl) {
                      try {
                          const clip = await this.loadImg(this.selectedAssetUrl);
                          ctx.drawImage(clip, -70, -140, 140, 140);
                      } catch (e) {}
                  }
                  if (this.canvasText.trim()) {
                      ctx.fillStyle = this.textColor;
                      ctx.font = `900 32px ${this.fontFamily}, sans-serif`;
                      ctx.textAlign = 'center';
                      ctx.fillText(this.canvasText.toUpperCase(), 0, this.uploadedImage ? 185 : 10);
                  }
                  ctx.restore();
                  return canvas.toDataURL('image/png');
              }
          }">
        @csrf
        <input type="hidden" name="product" value="{{ $productSlug }}">
        <input type="hidden" name="variant_id" :value="variantId">
        <input type="hidden" name="device_model_id" :value="selectedDeviceId">
        <input type="hidden" name="print_side_id" :value="activeSide.id">
        <input type="hidden" name="selected_color" :value="selectedColor">
        <input type="hidden" name="selected_size" :value="selectedSize">
        <input type="hidden" name="custom_text" :value="canvasText">
        <input type="hidden" name="text_color" :value="textColor">
        <input type="hidden" name="font_family" :value="fontFamily">
        <input type="hidden" name="clipart" :value="clipart">
        <input type="hidden" name="studio_asset_id" :value="selectedAssetId">
        <input type="hidden" name="pos_x" :value="artworkPosition.x">
        <input type="hidden" name="pos_y" :value="artworkPosition.y">
        <input type="hidden" name="rotation" :value="artworkPosition.rotation">
        <input type="hidden" name="scale" :value="artworkPosition.scale">
        <input type="hidden" name="crop_ratio" :value="cropRatio">
        <input type="hidden" name="preview_data_url" x-ref="previewDataUrlInput">
        <input type="hidden" name="submit_action" x-ref="submitActionInput" value="preview">

        @if($errors->any())
            <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif
        <div x-show="uploadError" x-cloak class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700" x-text="uploadError"></div>

        {{-- Context Header --}}
        <div class="bg-white rounded-xl p-3 shadow-xs border border-slate-100 flex items-center justify-between gap-2 mb-3">
            <div class="min-w-0">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-xs font-bold text-[#191c1d] truncate">{{ $productName }}</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-[#d1e4ff] text-[#001d35] text-[10px] font-bold" x-text="selectedColor"></span>
                    <template x-if="selectedDevice">
                        <span class="px-1.5 py-0.5 rounded-full bg-teal-50 text-teal-800 text-[10px] font-bold" x-text="selectedDevice.brand + ' ' + selectedDevice.model_name"></span>
                    </template>
                </div>
                <p class="text-[11px] text-[#58413b]">{{ $productSpec }} • Min. <span x-text="(activeSide.min_image_width_px || 300) + '×' + (activeSide.min_image_height_px || 300) + 'px'"></span></p>
            </div>
            <button type="button" @click="saveDraft(); alert('Draft tersimpan di browser Anda!')" class="px-2.5 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-700 shrink-0">Draft</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            {{-- LEFT: Interactive Canvas Mockup --}}
            <div class="md:col-span-7 flex flex-col gap-3">
                <div class="aspect-[4/5] bg-white rounded-2xl shadow-sm border border-slate-200 relative overflow-hidden flex items-center justify-center select-none" data-studio-preview="{{ $previewType }}">
                    <div class="absolute top-3 left-3 bg-white/90 px-2.5 py-1 rounded-full border border-slate-100 z-20">
                        <span class="text-[10px] font-bold text-[#006972]">300 DPI Siap Cetak</span>
                    </div>
                    <div class="absolute top-3 right-3 bg-slate-900/75 text-white px-2.5 py-1 rounded-full text-[10px] font-bold z-20" x-text="activeSide.label"></div>

                    {{-- Mockup SVGs --}}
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
                    <svg x-show="previewType === 'photo-print'" data-preview="photo-print" viewBox="0 0 400 400" class="w-full h-full" preserveAspectRatio="xMidYMid meet">
                        <rect x="64" y="44" width="272" height="312" rx="10" fill="#f8fafc" stroke="#1e293b" stroke-width="14"/>
                        <rect x="84" y="64" width="232" height="272" :fill="colorHex" stroke="#cbd5e1" stroke-width="2"/>
                    </svg>

                    {{-- Dynamic Admin-Controlled Print Safe Area --}}
                    <div class="absolute border-2 border-dashed border-[#f26b45] rounded-xl flex items-center justify-center overflow-hidden bg-orange-500/5 z-10"
                         :style="`top:${activeSide.area_top_pct}%; left:${activeSide.area_left_pct}%; width:${activeSide.area_width_pct}%; height:${activeSide.area_height_pct}%;`"
                         data-safe-area="{{ $previewType }}">
                        <div class="relative w-full h-full">
                            <div class="absolute flex flex-col items-center justify-center gap-1 p-1 -translate-x-1/2 -translate-y-1/2"
                                 :style="`left:${artworkPosition.x}%; top:${artworkPosition.y}%; transform: translate(-50%,-50%) rotate(${artworkPosition.rotation}deg) scale(${artworkPosition.scale});`">
                                <img x-show="selectedAssetUrl" :src="selectedAssetUrl" alt="Clipart" class="w-16 h-16 object-contain">
                                <img x-show="uploadedImage" :src="uploadedImage" alt="Gambar unggahan"
                                     class="max-w-[140px] max-h-[140px] object-contain"
                                     :class="cropRatio === '1:1' ? 'aspect-square object-cover rounded' : (cropRatio === '4:3' ? 'aspect-[4/3] object-cover rounded' : '')">
                                <span x-show="canvasText.trim()" class="max-w-[160px] break-words text-sm font-black tracking-wider uppercase drop-shadow-sm text-center"
                                      :style="`color:${textColor}; font-family:${fontFamily}, sans-serif;`" x-text="canvasText"></span>
                                <span x-show="!canvasText.trim() && !selectedAssetUrl && !uploadedImage" class="w-32 text-center text-[10px] font-semibold text-slate-500">
                                    Area cetak · upload foto, clipart, atau teks
                                </span>
                            </div>
                        </div>
                        <span class="absolute bottom-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded bg-white/95 px-1.5 py-0.5 text-[8px] font-bold text-slate-800 shadow-sm" x-text="activeSide.label"></span>
                    </div>

                    {{-- Canvas Manipulation Toolbar --}}
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white/95 rounded-full px-2.5 py-1 shadow-lg border border-slate-200 flex items-center gap-2 text-xs z-20">
                        <button type="button" @click="nudge(-5, 0)" title="Kiri">←</button>
                        <button type="button" @click="nudge(5, 0)" title="Kanan">→</button>
                        <button type="button" @click="nudge(0, -5)" title="Atas">↑</button>
                        <button type="button" @click="nudge(0, 5)" title="Bawah">↓</button>
                        <span class="text-slate-300">|</span>
                        <button type="button" @click="rotateArtwork()" title="Putar 45°">↻</button>
                        <button type="button" @click="artworkPosition.scale = Math.min(2.5, +(artworkPosition.scale + 0.1).toFixed(1))" title="Zoom In">＋</button>
                        <button type="button" @click="artworkPosition.scale = Math.max(0.4, +(artworkPosition.scale - 0.1).toFixed(1))" title="Zoom Out">−</button>
                        <button type="button" @click="resetArtwork()" class="text-[10px] font-bold text-slate-600 px-1">Reset</button>
                    </div>
                </div>

                {{-- Print Sides Switcher (if multiple sides configured by Admin) --}}
                <template x-if="printSides.length > 1">
                    <div class="flex gap-2 bg-white p-1.5 rounded-xl border border-slate-100">
                        <template x-for="(side, idx) in printSides" :key="idx">
                            <button type="button" @click="activeSideIndex = idx"
                                    :class="activeSideIndex === idx ? 'bg-[#f26b45] text-white' : 'text-slate-600'"
                                    class="flex-1 py-1.5 rounded-lg text-xs font-bold transition-all" x-text="side.label"></button>
                        </template>
                    </div>
                </template>
            </div>

            {{-- RIGHT: Controls Panel --}}
            <div class="md:col-span-5 flex flex-col gap-3">
                {{-- Device Model Selector (for Casing HP) --}}
                <template x-if="deviceModels.length > 0">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 space-y-2.5">
                        <span class="text-xs font-bold text-[#191c1d] block">Pilih Merek & Tipe Perangkat HP:</span>
                        <div class="grid grid-cols-2 gap-2">
                            <select x-model="selectedBrand" @change="onBrandChange()" class="px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                                <template x-for="b in brands" :key="b">
                                    <option :value="b" x-text="b"></option>
                                </template>
                            </select>
                            <select x-model="selectedDeviceId" class="px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                                <template x-for="dev in filteredDevices" :key="dev.id">
                                    <option :value="dev.id" x-text="dev.model_name"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </template>

                {{-- Tool Tabs --}}
                <div class="bg-white rounded-2xl p-1.5 shadow-xs border border-slate-100 grid grid-cols-3 gap-1 text-center">
                    @foreach ([['gambar','Upload & Crop'],['clipart','Clipart Studio'],['teks','Teks & Font']] as [$key, $label])
                        <button type="button" @click="activeTool = '{{ $key }}'"
                                :class="activeTool === '{{ $key }}' ? 'bg-[#ffdbd1] text-[#3b0900] font-black' : 'text-slate-600 hover:bg-slate-50'"
                                class="py-2 rounded-xl text-xs transition-all">{{ $label }}</button>
                    @endforeach
                </div>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    {{-- Upload & Crop Tool --}}
                    <div x-show="activeTool === 'gambar'" class="space-y-3">
                        <div class="border-2 border-dashed border-orange-200 rounded-xl p-4 text-center bg-orange-50/40">
                            <span class="text-xs font-bold text-[#191c1d] block">Upload Gambar / Foto</span>
                            <span class="text-[10px] text-slate-500 block mt-0.5">JPG, PNG, WEBP • Min <span x-text="(activeSide.min_image_width_px || 300) + '×' + (activeSide.min_image_height_px || 300) + 'px'"></span></span>
                            <input type="file" name="uploaded_image" accept="image/jpeg,image/png,image/webp"
                                   @change="handleUpload($event)"
                                   class="mt-2 block w-full text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-[#f26b45] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Rasio Crop Foto:</span>
                            <div class="grid grid-cols-3 gap-2 text-xs">
                                <button type="button" @click="cropRatio='free'" :class="cropRatio==='free' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200'" class="py-1.5 rounded-lg border font-bold">Bebas</button>
                                <button type="button" @click="cropRatio='1:1'" :class="cropRatio==='1:1' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200'" class="py-1.5 rounded-lg border font-bold">1:1 Kotak</button>
                                <button type="button" @click="cropRatio='4:3'" :class="cropRatio==='4:3' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200'" class="py-1.5 rounded-lg border font-bold">4:3 Lanskap</button>
                            </div>
                        </div>
                    </div>

                    {{-- DB-Driven Clipart & Templates --}}
                    <div x-show="activeTool === 'clipart'" class="space-y-3">
                        <template x-if="assetCategories.length === 0">
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada clipart aktif dari Admin Studio.</p>
                        </template>
                        <template x-if="assetCategories.length > 0">
                            <div class="space-y-2.5">
                                <div class="flex gap-1.5 overflow-x-auto pb-1">
                                    <template x-for="cat in assetCategories" :key="cat.id">
                                        <button type="button" @click="activeAssetCatId = cat.id"
                                                :class="activeAssetCatId == cat.id ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'"
                                                class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0" x-text="cat.name"></button>
                                    </template>
                                </div>
                                <div class="grid grid-cols-4 gap-2 max-h-44 overflow-y-auto">
                                    <template x-for="asset in activeAssetList" :key="asset.id">
                                        <button type="button" @click="selectAsset(asset)"
                                                :class="selectedAssetId === asset.id ? 'border-[#f26b45] bg-orange-50' : 'border-slate-200'"
                                                class="p-2 border rounded-xl flex flex-col items-center gap-1 hover:border-orange-300">
                                            <img :src="asset.file_url" :alt="asset.title"
                                                 x-on:error="failedAssets[asset.id] = true"
                                                 x-show="!failedAssets[asset.id]"
                                                 class="w-10 h-10 object-contain">
                                            <span x-show="failedAssets[asset.id]" class="text-[10px] text-red-500">Gagal muat</span>
                                            <span class="text-[9px] font-semibold text-slate-600 truncate w-full text-center" x-text="asset.title"></span>
                                        </button>
                                    </template>
                                </div>
                                <button x-show="selectedAssetId" type="button" @click="clearAsset()" class="text-[11px] font-semibold text-red-500 hover:underline">
                                    Hapus Clipart Terpilih
                                </button>
                            </div>
                        </template>
                    </div>

                    {{-- Text & Font Tool --}}
                    <div x-show="activeTool === 'teks'" class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Teks Kustom:</label>
                            <input type="text" x-model="canvasText" placeholder="Tulis kata atau nama…" class="w-full text-xs p-2.5 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Gaya Font:</label>
                            <select x-model="fontFamily" class="w-full text-xs p-2 rounded-xl border border-slate-200">
                                <option value="Inter">Inter (Modern Sans)</option>
                                <option value="Georgia">Georgia (Klasik Serif)</option>
                                <option value="Courier New">Courier (Retro Typewriter)</option>
                                <option value="Impact">Impact (Bold Sport)</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold">Warna:</span>
                            @foreach (['#f26b45','#191c1d','#006972','#ffffff','#b45309'] as $hex)
                                <button type="button" @click="textColor = '{{ $hex }}'"
                                        :class="textColor === '{{ $hex }}' ? 'ring-2 ring-orange-400' : ''"
                                        class="w-6 h-6 rounded-full border border-slate-300" style="background:{{ $hex }}"></button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Colors & Sizes --}}
                    <div class="pt-2 border-t border-slate-100 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold">Warna:</span>
                            <div class="flex gap-1.5">
                                <template x-for="c in colors" :key="c.name">
                                    <button type="button" @click="selectedColor = c.name" :title="c.name"
                                            class="w-6 h-6 rounded-full border"
                                            :class="selectedColor === c.name ? 'border-[#f26b45] ring-2 ring-orange-200' : 'border-slate-300'"
                                            :style="`background:${c.hex}`"></button>
                                </template>
                            </div>
                        </div>

                        @if (in_array($previewType, ['shirt','hoodie'], true) && count($sizes) > 0)
                        <div>
                            <span class="text-xs font-bold block mb-1.5">Ukuran:</span>
                            <div class="grid grid-cols-5 gap-2">
                                @foreach ($sizes as $size)
                                    <button type="button" @click="selectedSize = '{{ $size }}'"
                                            :class="selectedSize === '{{ $size }}' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200'"
                                            class="py-1.5 rounded-lg border text-xs font-bold">{{ $size }}</button>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div>
                            <label class="text-[11px] font-bold text-slate-600 block mb-1">Catatan Produksi (Opsional):</label>
                            <input type="text" name="customization_notes" x-model="customizationNotes" placeholder="Mis. Posisikan agak ke atas dada"
                                   class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                    </div>
                </div>

                {{-- Error Banner dekat tombol aksi --}}
                <div x-show="uploadError" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700" x-text="uploadError"></div>

                {{-- Action Buttons (Mobile & Desktop) --}}
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="prepareCompositeAndSubmit('preview')" :disabled="isSubmitting"
                            class="h-11 border border-[#f26b45] text-[#f26b45] hover:bg-orange-50 font-bold text-xs rounded-xl disabled:opacity-50">
                        <span x-show="!isSubmitting">Pratinjau Desain</span>
                        <span x-show="isSubmitting">Menyimpan…</span>
                    </button>
                    <button type="button" @click="prepareCompositeAndSubmit('cart')" :disabled="isSubmitting"
                            class="h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-xs rounded-xl shadow-md disabled:opacity-50">
                        <span x-show="!isSubmitting">Simpan ke Keranjang →</span>
                        <span x-show="isSubmitting">Menyimpan…</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="{{ $product->formatted_price }}" originalTotal="" discountBadge="{{ $printArea }}"
                           btnText="Simpan ke Keranjang"
                           onclick="window.dispatchEvent(new CustomEvent('studio-submit-cart'))" />
        </div>
    @endsection
</x-layouts.app>
