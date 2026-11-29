<x-layouts.app title="Keranjang Belanja">

    <x-navbar variant="subpage" title="Keranjang Belanja ({{ count($cartItems) }})" :backUrl="route('home')" />

    @php
        $initialSubtotal = $summary['subtotal'] ?? collect($cartItems)->sum(fn ($i) => ($i['raw_price'] ?? 0) * ($i['qty'] ?? 1));
        $appliedDiscount = $couponDiscount ?? 0;
        $finalTotal = max(0, $initialSubtotal - $appliedDiscount);
    @endphp

    <div class="px-4 py-3 flex-1 pb-28 md:pb-8">
        @if(session('success'))
            <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif
        @if($stockBlocked ?? false)
            <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs font-semibold text-red-700">
                Stok beberapa item berubah sejak dimasukkan ke keranjang. Sesuaikan jumlah atau hapus item bertanda merah sebelum lanjut ke checkout.
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            <div class="md:col-span-7 flex flex-col gap-3.5">
                <x-stepper :step="1" />

                @foreach ($cartItems as $item)
                    @php
                        $stockStatus = $item['stock_status'] ?? 'untracked';
                        $hasStockIssue = (bool) ($item['has_stock_issue'] ?? false);
                    @endphp
                    <div class="bg-white rounded-2xl p-4 shadow-sm border flex flex-col gap-3 {{ $hasStockIssue ? 'border-red-300 ring-1 ring-red-100' : 'border-slate-100' }}">
                        <div class="flex items-start gap-3">
                            <div class="w-24 h-28 rounded-xl bg-slate-50 border border-slate-200 relative overflow-hidden flex items-center justify-center shrink-0" data-cart-preview="{{ $item['preview_type'] }}">
                                @if(!empty($item['canvas_preview']))
                                    {{-- The saved canvas preview already contains both the product and its artwork. --}}
                                    <img src="{{ $item['canvas_preview'] }}" alt="Preview {{ $item['name'] }}" class="w-full h-full object-contain" data-cart-canvas-preview>
                                @else
                                @if($item['preview_type'] === 'shirt')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <path fill="{{ $item['color_hex'] }}" stroke="#00000033" stroke-width="3" d="M140 60 L112 70 L58 122 L86 168 L112 152 L112 342 Q112 352 122 352 L278 352 Q288 352 288 342 L288 152 L314 168 L342 122 L288 70 L260 60 C250 92 220 104 200 104 C180 104 150 92 140 60 Z"/>
                                    </svg>
                                @elseif($item['preview_type'] === 'mug')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <ellipse cx="200" cy="96" rx="112" ry="28" fill="#d9dde2"/>
                                        <path fill="{{ $item['color_hex'] }}" stroke="#00000033" stroke-width="3" d="M88 112 C88 100 96 96 112 96 L288 96 C304 96 312 100 312 112 L300 304 C298 332 278 344 200 344 C122 344 102 332 100 304 Z"/>
                                        <path fill="none" stroke="#00000055" stroke-width="18" d="M308 144 C388 144 388 282 308 282"/>
                                    </svg>
                                @elseif($item['preview_type'] === 'tote')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <path fill="none" stroke="#64748b" stroke-width="14" d="M145 156 C145 72 255 72 255 156"/>
                                        <path fill="{{ $item['color_hex'] }}" stroke="#00000033" stroke-width="3" d="M82 142 Q200 126 318 142 L300 344 Q200 358 100 344 Z"/>
                                    </svg>
                                @elseif($item['preview_type'] === 'hoodie')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <path fill="{{ $item['color_hex'] }}" stroke="#00000033" stroke-width="3" d="M142 92 C154 54 246 54 258 92 L282 112 L338 154 L306 214 L278 198 L286 342 Q200 358 114 342 L122 198 L94 214 L62 154 L118 112 Z"/>
                                    </svg>
                                @elseif($item['preview_type'] === 'phone-case')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <rect x="118" y="42" width="164" height="316" rx="36" fill="{{ $item['color_hex'] }}" stroke="#00000055" stroke-width="5"/>
                                        <rect x="136" y="62" width="72" height="82" rx="20" fill="#111827" fill-opacity=".78"/>
                                    </svg>
                                @elseif($item['preview_type'] === 'tumbler')
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <rect x="145" y="48" width="110" height="38" rx="12" fill="#374151"/>
                                        <path fill="{{ $item['color_hex'] }}" stroke="#00000033" stroke-width="3" d="M130 82 Q200 68 270 82 L258 318 Q252 352 200 354 Q148 352 142 318 Z"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 400 400" class="w-full h-full">
                                        <rect x="64" y="44" width="272" height="312" rx="10" fill="#f8fafc" stroke="#1e293b" stroke-width="14"/>
                                        <rect x="84" y="64" width="232" height="272" fill="{{ $item['color_hex'] }}"/>
                                    </svg>
                                @endif

                                @if($item['uploaded_image'] || $item['studio_asset_url'] || $item['custom_text'])
                                    <div class="absolute inset-[26%_24%_22%_24%] flex flex-col items-center justify-center gap-0.5 overflow-hidden pointer-events-none"
                                         style="transform: rotate({{ $item['rotation'] }}deg) scale({{ $item['scale'] }});">
                                        @if($item['studio_asset_url'])
                                            <img src="{{ $item['studio_asset_url'] }}" alt="Clipart" class="max-h-[35%] max-w-[60%] object-contain">
                                        @endif
                                        @if($item['uploaded_image'])
                                            <img src="{{ $item['uploaded_image'] }}" alt="{{ $item['name'] }}" class="max-h-[75%] max-w-[85%] object-contain" data-cart-design-image>
                                        @endif
                                        @if($item['custom_text'])
                                            <span class="text-[7px] font-black uppercase leading-tight text-center break-words max-w-full" style="color: {{ $item['text_color'] }};">{{ $item['custom_text'] }}</span>
                                        @endif
                                    </div>
                                @endif
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-xs font-bold text-[#191c1d] leading-snug">{{ $item['name'] }}</h3>
                                <p class="text-[11px] text-[#58413b] mt-0.5">{{ $item['variant'] }}</p>
                                <p class="text-[10px] text-teal-700 font-semibold mt-0.5">{{ $item['print_side'] }}</p>
                                <span class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold
                                    {{ $stockStatus === 'out' ? 'bg-red-100 text-red-700' : ($stockStatus === 'low' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $item['stock_label'] ?? 'Stok Tersedia' }}
                                    @if(($item['available_stock'] ?? null) !== null && $stockStatus !== 'out')
                                        · maks. {{ $item['max_qty'] }}
                                    @endif
                                </span>
                                @if(!empty($item['customization_notes']))
                                    <p class="text-[10px] text-amber-700 mt-0.5 truncate">Catatan: {{ $item['customization_notes'] }}</p>
                                @endif
                                <div class="text-sm font-extrabold text-[#f26b45] mt-2">{{ $item['price'] }}</div>
                            </div>
                        </div>

                        @if($hasStockIssue)
                            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 space-y-1">
                                @foreach(($item['stock_issues'] ?? []) as $issue)
                                    <p class="text-[11px] font-semibold text-red-700">⚠ {{ $issue }}</p>
                                @endforeach
                            </div>
                        @endif

                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <a href="{{ $item['edit_url'] }}" class="text-xs font-semibold text-blue-600 hover:underline">
                                    Edit Desain
                                </a>
                                <span class="text-slate-300">|</span>
                                @if(!empty($item['is_db_item']))
                                    <form method="POST" action="{{ route('cart.item.destroy', $item['id']) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-500 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <a href="{{ route('cart.empty') }}" class="text-xs font-semibold text-red-500 hover:underline">Hapus</a>
                                @endif
                            </div>

                            @if(!empty($item['is_db_item']))
                                <form method="POST" action="{{ route('cart.item.update', $item['id']) }}" class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                    @csrf @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item['qty'] - 1) }}" class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200">-</button>
                                    <span class="w-8 text-center text-xs font-bold text-[#191c1d]">{{ $item['qty'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['qty'] + 1 }}"
                                            {{ $item['qty'] >= ($item['max_qty'] ?? 999) ? 'disabled' : '' }}
                                            class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200 disabled:text-slate-300 disabled:cursor-not-allowed">+</button>
                                </form>
                            @else
                                <span class="text-xs font-bold text-[#191c1d]">Qty: {{ $item['qty'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('catalog') }}"
                   class="p-3 border-2 border-dashed border-slate-200 rounded-2xl flex items-center justify-center gap-2 text-xs font-bold text-[#f26b45] hover:border-orange-300 transition-colors bg-white/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span>Tambah Produk Lain</span>
                </a>
            </div>

            <div class="md:col-span-5 flex flex-col gap-3.5 md:sticky md:top-4">
                {{-- Server-Backed Coupon Form --}}
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <span class="text-xs font-bold text-[#191c1d]">Punya Kode Promo / Kupon?</span>
                    @if($couponCode)
                        <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2 text-xs">
                            <span class="font-bold text-emerald-700">✓ {{ $couponCode }} (−Rp{{ number_format($appliedDiscount, 0, ',', '.') }})</span>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 font-semibold hover:underline">Hapus</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Contoh: CIPTAHEMAT" required
                                   class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-200 focus:border-[#f26b45] outline-none uppercase">
                            <button type="submit" class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800">Pakai</button>
                        </form>
                    @endif
                </div>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <h4 class="text-xs font-bold text-[#191c1d] pb-2 border-b border-slate-100">Ringkasan Belanja</h4>
                    <div class="flex items-center justify-between text-xs text-[#58413b]">
                        <span>Subtotal ({{ $summary['total_qty'] ?? count($cartItems) }} barang)</span>
                        <span class="font-bold text-[#191c1d]">Rp{{ number_format($initialSubtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($appliedDiscount > 0)
                    <div class="flex items-center justify-between text-xs text-[#047857] font-bold">
                        <span>Potongan Kupon ({{ $couponCode }})</span><span>-Rp{{ number_format($appliedDiscount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <hr class="border-slate-100">
                    <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                        <span>Total Belanja</span>
                        <span class="text-base text-[#f26b45]">Rp{{ number_format($finalTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="hidden md:flex flex-col gap-2 mt-2 pt-2 border-t border-slate-100">
                        @if($stockBlocked ?? false)
                            <button type="button" disabled
                                    class="w-full h-11 bg-slate-300 text-slate-500 font-bold text-sm rounded-xl cursor-not-allowed flex items-center justify-center gap-2">
                                <span>Perbaiki Jumlah Stok Dulu</span>
                            </button>
                        @else
                            <a href="{{ route('checkout.address') }}"
                               class="w-full h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-md flex items-center justify-center gap-2 transition-all">
                                <span>Lanjut ke Alamat Pengiriman</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp{{ number_format($finalTotal, 0, ',', '.') }}"
                           originalTotal=""
                           discountBadge="{{ count($cartItems) }} Barang Terpilih"
                           btnText="Lanjut Pembelian"
                           :btnHref="route('checkout.address')"
                           :disabled="$stockBlocked ?? false"
                           disabledText="Perbaiki Jumlah Stok" />
        </div>
    @endsection
</x-layouts.app>
