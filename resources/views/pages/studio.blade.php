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
              variantOptions: {{ Js::from($variantStocks) }},
              colors: {{ Js::from($colors) }},
              deviceModels: {{ Js::from($deviceModels) }},
              stockTracked: {{ Js::from($stockTracked) }},
              productStock: {{ Js::from($productStock) }},
              productLowStockThreshold: {{ Js::from($productLowStockThreshold) }},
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
              get selectedVariantOption() {
                  return this.variantOptions.find(option => option.id == this.variantId) || null;
              },
              get selectedVariantImage() {
                  return this.selectedVariantOption?.mockup_image_url || null;
              },
              get availableStock() {
                  if (!this.stockTracked) return null;
                  let available = null;
                  if (this.variantOptions.length) {
                      available = this.selectedVariantOption ? this.selectedVariantOption.stock : 0;
                  } else {
                      available = this.productStock;
                  }
                  if (this.requiresDeviceModel) {
                      const device = this.deviceModels.find(d => d.id == this.selectedDeviceId);
                      const deviceStock = device ? device.stock : 0;
                      available = Math.min(available ?? deviceStock, deviceStock);
                  }
                  return available;
              },
              get isOutOfStock() {
                  return this.stockTracked && this.availableStock !== null && this.availableStock <= 0;
              },
              get isLowStock() {
                  if (!this.stockTracked || this.availableStock === null || this.availableStock <= 0) return false;
                  const threshold = this.selectedVariantOption?.low_stock_threshold ?? this.productLowStockThreshold;
                  return this.availableStock <= threshold;
              },
              get stockLabel() {
                  if (!this.stockTracked) return 'Stok Tersedia';
                  if (this.availableStock === null) return 'Stok Tersedia';
                  return this.availableStock <= 0 ? 'Stok Habis' : (this.isLowStock ? `Tersisa ${this.availableStock} pcs` : 'Stok Tersedia');
              },
              get stockBadgeClass() {
                  return this.isOutOfStock ? 'bg-red-100 text-red-700' : (this.isLowStock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700');
              },
              isColorOut(color) {
                  if (!this.stockTracked || !this.variantOptions.length) return false;
                  return !this.variantOptions.some(v => v.color === color && v.stock > 0);
              },
              isSizeOut(size) {
                  if (!this.stockTracked || !this.variantOptions.length) return false;
                  const hasSize = ['shirt', 'hoodie'].includes(this.previewType);
                  const match = this.variantOptions.find(v => v.color === this.selectedColor && (!hasSize || v.size === size));
                  return !match || match.stock <= 0;
              },
              isDeviceOut(device) {
                  return this.stockTracked && (!device || device.stock <= 0);
              },
              selectColor(color) {
                  this.selectedColor = color;
                  if (this.variantOptions.length && this.isSizeOut(this.selectedSize)) {
                      const alternative = this.variantOptions.find(v => v.color === color && v.stock > 0);
                      if (alternative) this.selectedSize = alternative.size;
                  }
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
                  if (this.stockTracked && this.isOutOfStock) {
                      this.uploadError = 'Stok kombinasi varian ini habis. Pilih warna, ukuran, atau tipe HP lain.';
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
                  const W = 600, H = 720;
                  const canvas = document.createElement('canvas');
                  canvas.width = W; canvas.height = H;
                  const ctx = canvas.getContext('2d');

                  // 1. Fill background with the selected product color
                  ctx.fillStyle = this.colorHex;
                  ctx.fillRect(0, 0, W, H);

                  // 2. Try to draw the photorealistic mockup SVG on top with multiply blend.
                  //    The SVG uses a white rectangle base so multiply(white, color) = color.
                  const mockupEl = document.querySelector('[data-mockup-container] svg[data-preview]');
                  if (mockupEl) {
                      try {
                          const svgData = new XMLSerializer().serializeToString(mockupEl);
                          const svgBlob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
                          const url = URL.createObjectURL(svgBlob);
                          const mockupImg = await this.loadImg(url);
                          ctx.globalCompositeOperation = 'multiply';
                          ctx.drawImage(mockupImg, 0, 0, W, H);
                          ctx.globalCompositeOperation = 'source-over';
                          URL.revokeObjectURL(url);
                      } catch (e) {}
                  } else if (this.selectedVariantImage) {
                      // Real variant image — just draw it directly
                      try {
                          const vi = await this.loadImg(this.selectedVariantImage);
                          ctx.drawImage(vi, 0, 0, W, H);
                      } catch (e) {}
                  }

                  // 3. Draw user artwork into the print safe area
                  const cx = (this.artworkPosition.x / 100) * W;
                  const cy = (this.artworkPosition.y / 100) * H;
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
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="stockBadgeClass" x-text="stockLabel"></span>
                </div>
                <p class="text-[11px] text-[#58413b]">{{ $productSpec }} • Min. <span x-text="(activeSide.min_image_width_px || 300) + '×' + (activeSide.min_image_height_px || 300) + 'px'"></span></p>
            </div>
            <button type="button" @click="saveDraft(); alert('Draft tersimpan di browser Anda!')" class="px-2.5 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-700 shrink-0">Draft</button>
        </div>

        <div x-show="isOutOfStock" x-cloak class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
            Stok kombinasi ini habis. Pilih warna/ukuran/tipe HP lain — tombol simpan dinonaktifkan sampai stok tersedia.
        </div>
        <div x-show="!isOutOfStock && isLowStock" x-cloak class="mb-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">
            Stok terbatas: tersisa <span x-text="availableStock"></span> pcs untuk pilihan ini.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            {{-- LEFT: Interactive Canvas Mockup --}}
            <div class="md:col-span-7 flex flex-col gap-3">
                <div class="aspect-[4/5] bg-slate-50 rounded-2xl shadow-sm border border-slate-200 relative overflow-hidden flex items-center justify-center select-none" data-studio-preview="{{ $previewType }}">
                    <div class="absolute top-3 left-3 bg-white/90 px-2.5 py-1 rounded-full border border-slate-100 z-20">
                        <span class="text-[10px] font-bold text-[#006972]">300 DPI Siap Cetak</span>
                    </div>
                    <div class="absolute top-3 right-3 bg-slate-900/75 text-white px-2.5 py-1 rounded-full text-[10px] font-bold z-20" x-text="activeSide.label"></div>

                    {{--
                        PHOTOREALISTIC MOCKUP RENDERING
                        ─────────────────────────────────
                        Technique: mix-blend-mode:multiply
                        • The colored background div shows the selected product color
                        • The white mockup SVG sits on top with mix-blend-mode:multiply
                          → white × color = color (product body takes the exact selected color)
                          → black/gray × color = darker shade (shadows & creases preserved)
                          → white areas with 0 opacity = background shows through (transparent zones)
                        • Result: a full-color photorealistic mockup that updates instantly on color change
                        • If the variant has a real uploaded mockup image, that overrides the SVG
                    --}}

                    {{-- Real variant mockup image (uploaded by admin/product manager) --}}
                    <template x-if="selectedVariantImage">
                        <img :src="selectedVariantImage" :alt="'Mockup ' + selectedColor"
                             class="w-full h-full object-contain z-10" data-studio-mockup-image>
                    </template>

                    {{-- Photorealistic mockup: colored background + white SVG with multiply blend --}}
                    <template x-if="!selectedVariantImage">
                        <div class="absolute inset-0 flex items-center justify-center p-4" data-mockup-container>
                            {{-- Color layer: this div holds the product color --}}
                            <div class="relative w-full h-full flex items-center justify-center" :style="`background: ${colorHex};`"
                                 style="border-radius: 12px; overflow: hidden;" data-mockup-color-layer>

                                {{-- White SVG mockup overlaid with multiply so white → product color --}}
                                {{-- SHIRT --}}
                                @if ($previewType === 'shirt')
                                <svg data-preview="shirt" viewBox="0 0 500 560" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <filter id="fabric" x="0%" y="0%" width="100%" height="100%">
                                      <feTurbulence type="fractalNoise" baseFrequency="0.65 0.65" numOctaves="4" seed="2" result="noise"/>
                                      <feColorMatrix type="saturate" values="0" in="noise" result="gN"/>
                                      <feBlend in="SourceGraphic" in2="gN" mode="soft-light"/>
                                    </filter>
                                    <linearGradient id="sH" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.26"/>
                                      <stop offset="12%"  stop-color="#000" stop-opacity="0.08"/>
                                      <stop offset="30%"  stop-color="#fff" stop-opacity="0.18"/>
                                      <stop offset="52%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="78%"  stop-color="#000" stop-opacity="0.07"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.30"/>
                                    </linearGradient>
                                    <linearGradient id="sV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="40%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
                                    </linearGradient>
                                    <linearGradient id="slL" x1="1" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.18"/>
                                      <stop offset="50%"  stop-color="#fff" stop-opacity="0.12"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.22"/>
                                    </linearGradient>
                                    <linearGradient id="slR" x1="0" y1="0" x2="1" y2="1">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.18"/>
                                      <stop offset="50%"  stop-color="#fff" stop-opacity="0.12"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.22"/>
                                    </linearGradient>
                                  </defs>
                                  <rect width="500" height="560" fill="white"/>
                                  <path fill="white" d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>
                                  <path fill="url(#sH)" d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>
                                  <path fill="url(#sV)" d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>
                                  <path fill="url(#slL)" opacity="0.7" d="M177 68 L128 78 L72 118 L44 162 L46 192 L102 160 L102 200 L180 160 L177 68 Z"/>
                                  <path fill="url(#slR)" opacity="0.7" d="M323 68 L372 78 L428 118 L456 162 L454 192 L398 160 L398 200 L320 160 L323 68 Z"/>
                                  <path fill="white" stroke="#00000018" stroke-width="1.5" d="M177 68 C187 110 218 128 250 128 C282 128 313 110 323 68 C313 72 302 82 290 88 C276 96 262 100 250 100 C238 100 224 96 210 88 C198 82 187 72 177 68 Z"/>
                                  <path fill="#000" fill-opacity="0.08" d="M177 68 C187 100 220 118 250 118 C280 118 313 100 323 68 C315 76 304 86 290 92 C275 100 263 104 250 104 C237 104 225 100 210 92 C196 86 185 76 177 68 Z"/>
                                  <line x1="102" y1="165" x2="102" y2="470" stroke="#000" stroke-opacity="0.09" stroke-width="1.5"/>
                                  <line x1="398" y1="165" x2="398" y2="470" stroke="#000" stroke-opacity="0.09" stroke-width="1.5"/>
                                  <path fill="none" stroke="#fff" stroke-opacity="0.22" stroke-width="1.5" d="M110 472 L390 472"/>
                                </svg>
                                @endif

                                {{-- HOODIE --}}
                                @if ($previewType === 'hoodie')
                                <svg data-preview="hoodie" viewBox="0 0 500 580" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <linearGradient id="hH" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.28"/>
                                      <stop offset="14%"  stop-color="#000" stop-opacity="0.07"/>
                                      <stop offset="32%"  stop-color="#fff" stop-opacity="0.16"/>
                                      <stop offset="55%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="82%"  stop-color="#000" stop-opacity="0.08"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.32"/>
                                    </linearGradient>
                                    <linearGradient id="hV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.10"/>
                                      <stop offset="45%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.20"/>
                                    </linearGradient>
                                    <linearGradient id="hdG" x1="0" y1="1" x2="0" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.14"/>
                                      <stop offset="60%"  stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.08"/>
                                    </linearGradient>
                                  </defs>
                                  <rect width="500" height="580" fill="white"/>
                                  <path fill="white" d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>
                                  <path fill="url(#hH)" d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>
                                  <path fill="url(#hV)" d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>
                                  <path fill="white" stroke="#00000018" stroke-width="2" d="M176 110 C184 148 212 162 250 162 C288 162 316 148 324 110 C310 60 290 44 250 44 C210 44 190 60 176 110 Z"/>
                                  <path fill="url(#hdG)" d="M176 110 C184 148 212 162 250 162 C288 162 316 148 324 110 C310 60 290 44 250 44 C210 44 190 60 176 110 Z"/>
                                  <path fill="#000" fill-opacity="0.14" d="M190 115 C196 145 220 158 250 158 C280 158 304 145 310 115 C304 76 280 58 250 58 C220 58 196 76 190 115 Z"/>
                                  <line x1="228" y1="162" x2="208" y2="310" stroke="#000" stroke-opacity="0.22" stroke-width="3" stroke-linecap="round"/>
                                  <ellipse cx="206" cy="316" rx="5" ry="7" fill="#2a2a2a"/>
                                  <line x1="272" y1="162" x2="292" y2="310" stroke="#000" stroke-opacity="0.22" stroke-width="3" stroke-linecap="round"/>
                                  <ellipse cx="294" cy="316" rx="5" ry="7" fill="#2a2a2a"/>
                                  <path fill="#000" fill-opacity="0.07" stroke="#000" stroke-opacity="0.10" stroke-width="1.5" d="M168 348 Q250 338 332 348 L326 440 Q250 450 174 440 Z"/>
                                  <path fill="#000" fill-opacity="0.10" d="M108 472 Q250 488 392 472 L392 494 Q250 510 108 494 Z"/>
                                  <line x1="108" y1="172" x2="108" y2="480" stroke="#000" stroke-opacity="0.09" stroke-width="1.5"/>
                                  <line x1="392" y1="172" x2="392" y2="480" stroke="#000" stroke-opacity="0.09" stroke-width="1.5"/>
                                </svg>
                                @endif

                                {{-- MUG --}}
                                @if ($previewType === 'mug')
                                <svg data-preview="mug" viewBox="0 0 500 540" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    {{-- Horizontal cylindrical shading: dark left edge, highlight, dark right edge --}}
                                    <linearGradient id="mCyl" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.38"/>
                                      <stop offset="10%"  stop-color="#fff" stop-opacity="0.28"/>
                                      <stop offset="24%"  stop-color="#fff" stop-opacity="0.10"/>
                                      <stop offset="58%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="82%"  stop-color="#000" stop-opacity="0.12"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.40"/>
                                    </linearGradient>
                                    <linearGradient id="mV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="60%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.20"/>
                                    </linearGradient>
                                    <linearGradient id="mRim" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#b0bec8" stop-opacity="1.0"/>
                                      <stop offset="40%"  stop-color="#e8edf2" stop-opacity="1.0"/>
                                      <stop offset="100%" stop-color="#8fa0b0" stop-opacity="1.0"/>
                                    </linearGradient>
                                    <linearGradient id="mBase" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.22"/>
                                      <stop offset="50%"  stop-color="#fff" stop-opacity="0.14"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.22"/>
                                    </linearGradient>
                                  </defs>
                                  <rect width="500" height="540" fill="white"/>

                                  {{-- Drop shadow under mug --}}
                                  <ellipse cx="248" cy="454" rx="130" ry="14" fill="#000" fill-opacity="0.12"/>

                                  {{-- Mug body: slightly tapered ceramic cylinder --}}
                                  <path fill="white"
                                        d="M108 120 C108 106 116 100 132 100 L368 100 C384 100 392 106 392 120
                                           L386 400 C384 432 346 448 248 448 C150 448 116 432 114 400 Z"/>
                                  <path fill="url(#mCyl)"
                                        d="M108 120 C108 106 116 100 132 100 L368 100 C384 100 392 106 392 120
                                           L386 400 C384 432 346 448 248 448 C150 448 116 432 114 400 Z"/>
                                  <path fill="url(#mV)"
                                        d="M108 120 C108 106 116 100 132 100 L368 100 C384 100 392 106 392 120
                                           L386 400 C384 432 346 448 248 448 C150 448 116 432 114 400 Z"/>

                                  {{-- Specular highlight strip on the left side --}}
                                  <path fill="#fff" fill-opacity="0.18" d="M128 108 L136 108 L136 428 C130 420 120 406 118 390 Z"/>

                                  {{-- Handle (D-shape) --}}
                                  <path fill="white" stroke="#00000018" stroke-width="2"
                                        d="M388 162 C474 162 494 204 494 240 C494 276 474 318 388 318"/>
                                  {{-- Handle inner edge thickness --}}
                                  <path fill="none" stroke="#fff" stroke-width="20"
                                        d="M390 174 C462 174 480 208 480 240 C480 272 462 306 390 306"/>
                                  <path fill="none" stroke="#000" stroke-opacity="0.16" stroke-width="8"
                                        d="M390 174 C462 174 480 208 480 240 C480 272 462 306 390 306"/>
                                  {{-- Handle attachment shadows --}}
                                  <ellipse cx="389" cy="168" rx="7" ry="5" fill="#000" fill-opacity="0.14"/>
                                  <ellipse cx="389" cy="312" rx="7" ry="5" fill="#000" fill-opacity="0.14"/>

                                  {{-- Top rim ellipse (ceramic lip) --}}
                                  <ellipse cx="250" cy="100" rx="142" ry="36" fill="url(#mRim)" stroke="#8899aa" stroke-opacity="0.4" stroke-width="2"/>
                                  {{-- Inner rim darkness (depth) --}}
                                  <ellipse cx="250" cy="98" rx="122" ry="24" fill="#6b7a8a" fill-opacity="0.55"/>
                                  <ellipse cx="250" cy="96" rx="106" ry="17" fill="#3b2008" fill-opacity="0.80"/>
                                  <ellipse cx="250" cy="94" rx="88"  ry="11" fill="#1e120a" fill-opacity="0.60"/>

                                  {{-- Base bottom ellipse --}}
                                  <ellipse cx="248" cy="444" rx="128" ry="18" fill="white" stroke="#00000018" stroke-width="2"/>
                                  <ellipse cx="248" cy="444" rx="128" ry="18" fill="url(#mBase)"/>

                                  {{-- Left side-seam crease --}}
                                  <line x1="114" y1="122" x2="116" y2="398" stroke="#000" stroke-opacity="0.08" stroke-width="2"/>
                                  {{-- Right side-seam crease --}}
                                  <line x1="386" y1="122" x2="384" y2="398" stroke="#000" stroke-opacity="0.08" stroke-width="2"/>
                                </svg>
                                @endif

                                {{-- TOTE --}}
                                @if ($previewType === 'tote')
                                <svg data-preview="tote" viewBox="0 0 500 540" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <linearGradient id="bH" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.24"/>
                                      <stop offset="16%"  stop-color="#fff" stop-opacity="0.14"/>
                                      <stop offset="50%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="82%"  stop-color="#000" stop-opacity="0.08"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.26"/>
                                    </linearGradient>
                                    <linearGradient id="bV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
                                    </linearGradient>
                                  </defs>
                                  <rect width="500" height="540" fill="white"/>
                                  <path fill="white" d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>
                                  <path fill="url(#bH)" d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>
                                  <path fill="url(#bV)" d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>
                                  <path fill="none" stroke="white" stroke-width="18" stroke-linecap="round" d="M148 170 C148 72 258 72 258 170"/>
                                  <path fill="none" stroke="#000" stroke-opacity="0.22" stroke-width="18" stroke-linecap="round" d="M148 170 C148 72 258 72 258 170"/>
                                  <path fill="none" stroke="white" stroke-width="14" stroke-linecap="round" d="M148 170 C148 72 258 72 258 170"/>
                                  <path fill="none" stroke="white" stroke-width="18" stroke-linecap="round" d="M242 170 C242 72 352 72 352 170"/>
                                  <path fill="none" stroke="#000" stroke-opacity="0.22" stroke-width="18" stroke-linecap="round" d="M242 170 C242 72 352 72 352 170"/>
                                  <path fill="none" stroke="white" stroke-width="14" stroke-linecap="round" d="M242 170 C242 72 352 72 352 170"/>
                                  <path fill="#000" fill-opacity="0.14" d="M104 450 Q94 452 86 170 L110 174 Z"/>
                                  <path fill="#000" fill-opacity="0.14" d="M396 450 Q406 452 414 170 L390 174 Z"/>
                                  <path fill="none" stroke="#000" stroke-opacity="0.14" stroke-width="2" d="M104 450 Q250 468 396 450"/>
                                </svg>
                                @endif

                                {{-- PHONE CASE --}}
                                @if ($previewType === 'phone-case')
                                <svg data-preview="phone-case" viewBox="0 0 500 560" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <linearGradient id="cH" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.30"/>
                                      <stop offset="10%"  stop-color="#fff" stop-opacity="0.24"/>
                                      <stop offset="30%"  stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="68%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="88%"  stop-color="#000" stop-opacity="0.12"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.32"/>
                                    </linearGradient>
                                    <linearGradient id="cV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.10"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
                                    </linearGradient>
                                    <radialGradient id="cLens" cx="38%" cy="38%" r="62%">
                                      <stop offset="0%"   stop-color="#c8d8e8"/>
                                      <stop offset="40%"  stop-color="#2a3a4a"/>
                                      <stop offset="100%" stop-color="#0a1a2a"/>
                                    </radialGradient>
                                  </defs>
                                  <rect width="500" height="560" fill="white"/>
                                  <rect x="140" y="52" width="220" height="456" rx="44" fill="white"/>
                                  <rect x="140" y="52" width="220" height="456" rx="44" fill="url(#cH)"/>
                                  <rect x="140" y="52" width="220" height="456" rx="44" fill="url(#cV)"/>
                                  <rect x="143" y="55" width="214" height="450" rx="41" fill="none" stroke="#fff" stroke-opacity="0.26" stroke-width="2"/>
                                  <rect x="156" y="70" width="94" height="104" rx="24" fill="#000" fill-opacity="0.72"/>
                                  <circle cx="192" cy="104" r="22" fill="url(#cLens)"/>
                                  <circle cx="192" cy="104" r="14" fill="#0a1a2a"/>
                                  <circle cx="230" cy="140" r="20" fill="url(#cLens)"/>
                                  <circle cx="230" cy="140" r="12" fill="#0a1a2a"/>
                                  <circle cx="236" cy="104" r="8" fill="#f0d060" fill-opacity="0.86"/>
                                  <rect x="136" y="138" width="7" height="40" rx="3.5" fill="white" stroke="#000" stroke-opacity="0.22" stroke-width="1"/>
                                  <rect x="136" y="190" width="7" height="40" rx="3.5" fill="white" stroke="#000" stroke-opacity="0.22" stroke-width="1"/>
                                  <rect x="357" y="150" width="7" height="52" rx="3.5" fill="white" stroke="#000" stroke-opacity="0.22" stroke-width="1"/>
                                  <rect x="230" y="492" width="40" height="8" rx="4" fill="#000" fill-opacity="0.44"/>
                                </svg>
                                @endif

                                {{-- TUMBLER --}}
                                @if ($previewType === 'tumbler')
                                <svg data-preview="tumbler" viewBox="0 0 500 540" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <linearGradient id="tH" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.36"/>
                                      <stop offset="12%"  stop-color="#fff" stop-opacity="0.26"/>
                                      <stop offset="28%"  stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="62%"  stop-color="#000" stop-opacity="0.00"/>
                                      <stop offset="84%"  stop-color="#000" stop-opacity="0.12"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.40"/>
                                    </linearGradient>
                                    <linearGradient id="tV" x1="0" y1="0" x2="0" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.07"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.14"/>
                                    </linearGradient>
                                    <linearGradient id="lG" x1="0" y1="0" x2="1" y2="0">
                                      <stop offset="0%"   stop-color="#000" stop-opacity="0.26"/>
                                      <stop offset="30%"  stop-color="#fff" stop-opacity="0.18"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.26"/>
                                    </linearGradient>
                                  </defs>
                                  <rect width="500" height="540" fill="white"/>
                                  <path fill="white" d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>
                                  <path fill="url(#tH)" d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>
                                  <path fill="url(#tV)" d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>
                                  <ellipse cx="250" cy="108" rx="90" ry="20" fill="white" stroke="#00000030" stroke-width="2"/>
                                  <ellipse cx="250" cy="108" rx="90" ry="20" fill="url(#lG)"/>
                                  <ellipse cx="250" cy="106" rx="74" ry="12" fill="#000" fill-opacity="0.22"/>
                                  <ellipse cx="250" cy="84"  rx="82" ry="18" fill="#2d3748"/>
                                  <rect x="186" y="50" width="128" height="38" rx="14" fill="#374151"/>
                                  <rect x="190" y="38" width="120" height="28" rx="10" fill="#1f2937"/>
                                  <ellipse cx="250" cy="40" rx="8" ry="6" fill="#111827"/>
                                  <ellipse cx="250" cy="452" rx="76" ry="12" fill="white" stroke="#00000030" stroke-width="2"/>
                                  <ellipse cx="250" cy="452" rx="76" ry="12" fill="#000" fill-opacity="0.14"/>
                                </svg>
                                @endif

                                {{-- PHOTO PRINT --}}
                                @if ($previewType === 'photo-print')
                                <svg data-preview="photo-print" viewBox="0 0 500 560" class="w-full h-full"
                                     style="mix-blend-mode: multiply; position: absolute; inset: 0;"
                                     preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                                  <defs>
                                    <linearGradient id="gls" x1="0" y1="0" x2="1" y2="1">
                                      <stop offset="0%"   stop-color="#fff" stop-opacity="0.42"/>
                                      <stop offset="30%"  stop-color="#fff" stop-opacity="0.08"/>
                                      <stop offset="100%" stop-color="#000" stop-opacity="0.04"/>
                                    </linearGradient>
                                  </defs>
                                  {{-- White border stays white (multiply white × color = color, but border is outside print area) --}}
                                  <rect width="500" height="560" fill="white"/>
                                  <rect x="72" y="52" width="356" height="456" rx="6" fill="#f8fafc"/>
                                  <rect x="92" y="72" width="316" height="376" fill="white"/>
                                  <rect x="92" y="72" width="316" height="376" fill="url(#gls)"/>
                                  <rect x="92" y="448" width="316" height="44" fill="#f4f6f8"/>
                                  <rect x="72" y="52" width="356" height="456" rx="6" fill="none" stroke="#d4d8dc" stroke-width="1.5"/>
                                  <line x1="112" y1="464" x2="234" y2="464" stroke="#c8cdd2" stroke-width="1.5" stroke-linecap="round"/>
                                  <line x1="112" y1="474" x2="196" y2="474" stroke="#c8cdd2" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                @endif

                                {{-- DEFAULT fallback for unlisted types --}}
                                @if (!in_array($previewType, ['shirt','hoodie','mug','tote','phone-case','tumbler','photo-print']))
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-white/60 text-xs">Mockup tidak tersedia</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </template>

                    {{-- Dynamic Admin-Controlled Print Safe Area --}}
                    <div class="absolute border-2 border-dashed border-[#f26b45] rounded-xl flex items-center justify-center overflow-hidden bg-orange-500/5 z-10"
                         :style="`top:${activeSide.area_top_pct}%; left:${activeSide.area_left_pct}%; width:${activeSide.area_width_pct}%; height:${activeSide.area_height_pct}%;`"
                         data-safe-area="{{ $previewType }}"
                         data-safe-label="{{ $safeArea['data_label'] ?? $safeArea['label'] }}"
                         data-safe-side="{{ $safeArea['data_side'] ?? $safeArea['side'] }}">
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
                                    Area cetak kosong · tambahkan teks, gambar, atau clipart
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
                {{-- Device Model Selector (for Casing HP) - hidden per UI spec --}}
                <template x-if="deviceModels.length > 0">
                    <div class="hidden">
                        <select x-model="selectedBrand" @change="onBrandChange()">
                            <template x-for="b in brands" :key="b">
                                <option :value="b" x-text="b"></option>
                            </template>
                        </select>
                        <select x-model="selectedDeviceId">
                            <template x-for="dev in filteredDevices" :key="dev.id">
                                <option :value="dev.id" :disabled="isDeviceOut(dev)" x-text="dev.model_name"></option>
                            </template>
                        </select>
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
                                    <button type="button" @click="selectColor(c.name)"
                                            :title="isColorOut(c.name) ? c.name + ' — stok habis' : c.name"
                                            :disabled="isColorOut(c.name)"
                                            class="w-6 h-6 rounded-full border relative"
                                            :class="[
                                                selectedColor === c.name ? 'border-[#f26b45] ring-2 ring-orange-200' : 'border-slate-300',
                                                isColorOut(c.name) ? 'opacity-35 cursor-not-allowed' : ''
                                            ]"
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
                                            :disabled="isSizeOut('{{ $size }}')"
                                            :class="[
                                                selectedSize === '{{ $size }}' ? 'border-[#f26b45] bg-orange-50 text-[#f26b45]' : 'border-slate-200',
                                                isSizeOut('{{ $size }}') ? 'opacity-35 line-through cursor-not-allowed' : ''
                                            ]"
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

                {{-- Action Buttons (Desktop only — mobile uses sticky dock) --}}
                <div class="hidden md:grid grid-cols-2 gap-2">
                    <button type="button" @click="prepareCompositeAndSubmit('preview')" :disabled="isSubmitting || isOutOfStock"
                            class="h-11 border border-[#f26b45] text-[#f26b45] hover:bg-orange-50 font-bold text-xs rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!isSubmitting">Pratinjau Desain</span>
                        <span x-show="isSubmitting">Menyimpan…</span>
                    </button>
                    <button type="button" @click="prepareCompositeAndSubmit('cart')" :disabled="isSubmitting || isOutOfStock"
                            class="h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-xs rounded-xl shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!isSubmitting" x-text="isOutOfStock ? 'Stok Habis' : 'Simpan ke Keranjang →'"></span>
                        <span x-show="isSubmitting">Menyimpan…</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <aside class="fixed inset-x-0 bottom-0 left-1/2 z-[80] w-full max-w-[420px] -translate-x-1/2 bg-white/95 backdrop-blur-md px-4 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex flex-col min-w-0">
                        <span class="text-[10px] text-[#58413b]">{{ $product->name }}</span>
                        <span class="text-base font-extrabold text-[#191c1d] leading-tight">{{ $product->formatted_price }}</span>
                        <span class="text-[10px] text-slate-400 truncate">{{ $printArea }}</span>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('studio-submit-preview'))"
                                class="h-[52px] px-4 border border-[#f26b45] text-[#f26b45] font-bold text-xs rounded-xl flex items-center justify-center">
                            Pratinjau
                        </button>
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('studio-submit-cart'))"
                                class="h-[52px] px-4 bg-[#f26b45] text-white font-bold text-xs rounded-xl shadow-lg flex items-center justify-center gap-1">
                            Simpan
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    @endsection
</x-layouts.app>
