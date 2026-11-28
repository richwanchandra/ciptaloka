<x-layouts.app title="Keranjang Belanja">

    <x-navbar variant="subpage" title="Keranjang Belanja ({{ count($cartItems) }})" :backUrl="route('home')" />

    @php
        $initialQty = (int) ($cartItems[0]['qty'] ?? 1);
        $initialSubtotal = collect($cartItems)->sum(fn ($i) => ($i['raw_price'] ?? 0) * ($i['qty'] ?? 1));
    @endphp

    <div class="px-4 py-3 flex-1 pb-28 md:pb-8"
         x-data="{
             qty: {{ $initialQty }},
             voucherCode: '',
             voucherApplied: false,
             baseTotal: {{ $initialSubtotal }},
             singlePrice: {{ $cartItems[0]['raw_price'] ?? 59000 }},
             itemCount: {{ count($cartItems) }},
             get subtotal() { return this.itemCount === 1 ? (this.singlePrice * this.qty) : this.baseTotal; },
             get discount() { return this.voucherApplied ? 10000 : 0; },
             get total() { return Math.max(0, this.subtotal - this.discount); },
             formatRupiah(num) {
                 return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
             }
         }">

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            <div class="md:col-span-7 flex flex-col gap-3.5">
                <x-stepper :step="1" />

                @foreach ($cartItems as $item)
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-24 h-28 rounded-xl bg-slate-50 border border-slate-200 relative overflow-hidden flex items-center justify-center shrink-0" data-cart-preview="{{ $item['preview_type'] }}">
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
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-xs font-bold text-[#191c1d] leading-snug">{{ $item['name'] }}</h3>
                                <p class="text-[11px] text-[#58413b] mt-0.5">{{ $item['variant'] }}</p>
                                <p class="text-[10px] text-teal-700 font-semibold mt-0.5">{{ $item['print_side'] }}</p>
                                @if(!empty($item['customization_notes']))
                                    <p class="text-[10px] text-amber-700 mt-0.5 truncate">Catatan: {{ $item['customization_notes'] }}</p>
                                @endif
                                <div class="text-sm font-extrabold text-[#f26b45] mt-2">{{ $item['price'] }}</div>
                            </div>
                        </div>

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
                                    <button type="submit" name="quantity" value="{{ $item['qty'] + 1 }}" class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200">+</button>
                                </form>
                            @else
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                    <button type="button" @click="if(qty > 1) qty--" class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200">-</button>
                                    <span class="w-8 text-center text-xs font-bold text-[#191c1d]" x-text="qty">1</span>
                                    <button type="button" @click="qty++" class="w-8 h-8 flex items-center justify-center font-bold text-slate-700 hover:bg-slate-200">+</button>
                                </div>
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
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <span class="text-xs font-bold text-[#191c1d]">Punya Kode Promo / Kupon?</span>
                    <div class="flex gap-2">
                        <input type="text" x-model="voucherCode" placeholder="Contoh: CIPTAHEMAT"
                               class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-200 focus:border-[#f26b45] outline-none">
                        <button type="button" @click="voucherApplied = true"
                                class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800">Pakai</button>
                    </div>
                    <div x-show="voucherApplied" class="text-[11px] text-[#047857] font-semibold">✓ Diskon Rp10.000 diterapkan</div>
                </div>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <h4 class="text-xs font-bold text-[#191c1d] pb-2 border-b border-slate-100">Ringkasan Belanja</h4>
                    <div class="flex items-center justify-between text-xs text-[#58413b]">
                        <span>Total Harga (<span x-text="itemCount === 1 ? qty : itemCount"></span> item)</span>
                        <span class="font-bold text-[#191c1d]" x-text="formatRupiah(subtotal)">Rp{{ number_format($initialSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div x-show="voucherApplied" class="flex items-center justify-between text-xs text-[#047857] font-bold">
                        <span>Potongan Kupon</span><span>-Rp10.000</span>
                    </div>
                    <hr class="border-slate-100">
                    <div class="flex items-center justify-between text-sm font-black text-[#191c1d]">
                        <span>Total Belanja</span>
                        <span class="text-base text-[#f26b45]" x-text="formatRupiah(total)">Rp{{ number_format($initialSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="hidden md:flex flex-col gap-2 mt-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('checkout.address') }}"
                           class="w-full h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-md flex items-center justify-center gap-2 transition-all">
                            <span>Lanjut ke Alamat Pengiriman</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp{{ number_format($initialSubtotal, 0, ',', '.') }}"
                           originalTotal=""
                           discountBadge="{{ count($cartItems) }} Barang Terpilih"
                           btnText="Lanjut Pembelian"
                           :btnHref="route('checkout.address')" />
        </div>
    @endsection
</x-layouts.app>
