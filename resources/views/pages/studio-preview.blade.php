<x-layouts.app title="Pratinjau & Simpan Desain">
    <x-navbar variant="subpage" title="Pratinjau Desain" :backUrl="route('studio', ['product' => $productSlug])" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{ selectedColor: {{ Js::from($selectedColor) }}, selectedColorHex: {{ Js::from($selectedColorHex) }}, previewType: {{ Js::from($previewType) }}, get colorHex() { return this.selectedColorHex; } }">
        <div class="bg-white rounded-xl p-3 border border-slate-100 text-xs">
            <strong class="text-[#191c1d]">{{ $product->name }}</strong>
            <p class="text-[#58413b] mt-0.5">{{ $product->material }} · {{ $product->print_area_spec }}</p>
            <p class="mt-1 font-bold text-[#f26b45]">
                Warna: {{ $selectedColor }}
                @if($selectedSize && in_array($previewType,['shirt','hoodie'])) · Ukuran: {{ $selectedSize }} @endif
                @if($design?->deviceModel) · {{ $design->deviceModel->brand }} {{ $design->deviceModel->model_name }} @endif
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-6">
        <div class="aspect-square bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center justify-center relative overflow-hidden lg:col-span-7" data-preview-type="{{ $previewType }}">
            <div class="absolute top-3 right-3 z-20 rounded-full bg-slate-900/70 px-2.5 py-1 text-[10px] font-bold text-white" data-safe-side="{{ $safeArea['data_side'] ?? $safeArea['side'] }}">{{ $safeArea['side'] }}</div>
            <svg x-show="previewType === 'shirt'" data-preview="shirt" viewBox="0 0 400 400" class="w-full h-full">
                <path :fill="colorHex" stroke="#00000033" stroke-width="2" d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 Q112 352 122 352 L278 352 Q288 352 288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
            </svg>
            <svg x-show="previewType === 'mug'" data-preview="mug" viewBox="0 0 400 400" class="w-full h-full">
                <ellipse cx="200" cy="96" rx="112" ry="28" fill="#d9dde2"/>
                <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M88 112 C88 100 96 96 112 96 L288 96 C304 96 312 100 312 112 L300 304 C298 332 278 344 200 344 C122 344 102 332 100 304 Z"/>
                <path fill="none" stroke="#00000055" stroke-width="18" d="M308 144 C388 144 388 282 308 282"/>
            </svg>
            <svg x-show="previewType === 'tote'" data-preview="tote" viewBox="0 0 400 400" class="w-full h-full">
                <path fill="none" stroke="#64748b" stroke-width="14" d="M145 156 C145 72 255 72 255 156"/>
                <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M82 142 Q200 126 318 142 L300 344 Q200 358 100 344 Z"/>
            </svg>
            <svg x-show="previewType === 'hoodie'" data-preview="hoodie" viewBox="0 0 400 400" class="w-full h-full">
                <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L282 112 L338 154 L306 214 L278 198 L286 342 Q200 358 114 342 L122 198 L94 214 L62 154 L118 112 Z"/>
            </svg>
            <svg x-show="previewType === 'phone-case'" data-preview="phone-case" viewBox="0 0 400 400" class="w-full h-full">
                <rect x="118" y="42" width="164" height="316" rx="36" :fill="colorHex" stroke="#00000055" stroke-width="5"/>
                <rect x="136" y="62" width="72" height="82" rx="20" fill="#111827" fill-opacity=".78"/>
            </svg>
            <svg x-show="previewType === 'tumbler'" data-preview="tumbler" viewBox="0 0 400 400" class="w-full h-full">
                <rect x="145" y="48" width="110" height="38" rx="12" fill="#374151"/>
                <path :fill="colorHex" stroke="#00000033" stroke-width="3" d="M130 82 Q200 68 270 82 L258 318 Q252 352 200 354 Q148 352 142 318 Z"/>
                <ellipse cx="200" cy="82" rx="70" ry="16" :fill="colorHex"/>
            </svg>
            <svg x-show="previewType === 'photo-print'" data-preview="photo-print" viewBox="0 0 400 400" class="w-full h-full">
                <rect x="64" y="44" width="272" height="312" rx="10" fill="#f8fafc" stroke="#1e293b" stroke-width="14"/>
                <rect x="84" y="64" width="232" height="272" :fill="colorHex" stroke="#cbd5e1" stroke-width="2"/>
            </svg>

            <div class="absolute z-10 border-2 border-dashed border-[#f26b45] rounded-xl flex items-center justify-center overflow-hidden p-2 bg-transparent"
                 style="top:{{ $printSide['area_top_pct'] ?? 20 }}%; left:{{ $printSide['area_left_pct'] ?? 25 }}%; width:{{ $printSide['area_width_pct'] ?? 50 }}%; height:{{ $printSide['area_height_pct'] ?? 60 }}%;"
                 data-safe-area="{{ $previewType }}"
                 data-safe-label="{{ $safeArea['data_label'] ?? $safeArea['label'] }}"
                 data-safe-side="{{ $safeArea['data_side'] ?? $safeArea['side'] }}">
                <div class="relative flex h-full w-full flex-col items-center justify-center gap-1 text-center"
                     style="transform: rotate({{ $design?->rotation ?? 0 }}deg) scale({{ $design?->scale ?? 1 }});">
                    @if($design)
                        @if($design->metadata['studio_asset']['file_url'] ?? null)
                            <img src="{{ $design->metadata['studio_asset']['file_url'] }}" alt="Clipart" class="max-h-[35%] max-w-[60%] object-contain">
                        @endif
                        @if($design->metadata['clipart'] ?? null)
                            <span class="text-2xl leading-none" data-saved-clipart="{{ $design->metadata['clipart'] }}">{{ $design->metadata['clipart'] }}</span>
                        @endif
                        @if($design->metadata['uploaded_image_url'] ?? $design->preview_image_url ?? null)
                            <img src="{{ $design->metadata['uploaded_image_url'] ?? $design->preview_image_url }}" alt="Gambar desain pelanggan" class="max-h-[55%] max-w-[82%] w-full object-contain" data-saved-upload>
                        @endif
                        @if($design->custom_text)
                            <span class="max-w-full break-words text-sm font-black tracking-tight uppercase" style="color: {{ $design->text_color }};" data-saved-text="{{ $design->custom_text }}">{{ $design->custom_text }}</span>
                        @endif
                    @endif
                </div>
                <span class="absolute bottom-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded bg-white/95 px-1.5 py-0.5 text-[8px] font-bold text-slate-800 shadow-sm">{{ $safeArea['label'] }}</span>
            </div>
        </div>

        @unless($design)
            <p class="text-xs text-slate-500 lg:col-span-7">Belum ada desain tersimpan. Kembali ke studio untuk menambahkan karya.</p>
        @endunless

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3 lg:col-span-5 lg:self-start">
            <h3 class="text-sm font-bold text-[#191c1d]">Validasi Area Cetak & Spesifikasi</h3>
            <div class="space-y-2 text-xs text-[#58413b]">
                <div class="flex items-center justify-between py-1 border-b border-slate-100"><span>Produk</span><strong class="text-[#191c1d]">{{ $product->name }}</strong></div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100"><span>Bahan</span><strong class="text-[#191c1d]">{{ $product->material }}</strong></div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100"><span>Area Cetak</span><strong class="text-[#191c1d]">{{ $safeArea['label'] }}</strong></div>
                @if($design)
                    <div class="py-1 border-b border-slate-100">
                        <span class="text-[#58413b]">
                            Warna: {{ $design->metadata['product_color_name'] ?? 'Putih' }}
                            @if($design->metadata['product_size'] ?? null)
                                · Ukuran: {{ $design->metadata['product_size'] }}
                            @endif
                        </span>
                    </div>
                @endif
                <div class="flex items-center justify-between py-1 border-b border-slate-100"><span>Teknik Cetak</span><strong class="text-[#047857]">{{ $product->print_technique }}</strong></div>
                @if($design?->metadata['customization_notes'] ?? null)
                <div class="py-1 text-amber-800 bg-amber-50 rounded-lg px-2.5">Catatan: {{ $design->metadata['customization_notes'] }}</div>
                @endif
            </div>
        </div>
        </div>
    </div>

    @section('bottom-bar')
        <x-sticky-dock total="{{ $product->formatted_price }}" originalTotal="" discountBadge="Siap Masuk Keranjang" btnText="Lihat di Keranjang" :btnHref="route('cart.index', $design ? ['design' => $design->id] : [])" />
    @endsection
</x-layouts.app>
