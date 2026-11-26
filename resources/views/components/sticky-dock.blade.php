@props([
    'total' => 'Rp55.000',
    'originalTotal' => 'Rp75.000',
    'discountBadge' => 'Hemat Rp20.000 dengan Poin',
    'btnText' => 'Bayar Rp55.000',
    'btnHref' => '#',
    'btnType' => 'button',
    'showDiscount' => true,
])

<!-- Sticky Bottom Checkout Action Dock (Figma 102:249) -->
<aside class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full">
    <div class="flex items-center justify-between gap-3">
        <!-- Left Price Summary Deck -->
        <div class="flex flex-col">
            <div class="flex items-center gap-1.5 text-xs text-[#58413b]">
                <span>Total Bayar:</span>
                @if($originalTotal)
                    <span class="line-through text-slate-400 text-[11px]" x-show="pointsApplied">{{ $originalTotal }}</span>
                @endif
            </div>
            
            <div class="text-xl font-extrabold text-[#191c1d] tracking-tight leading-tight">
                <span x-text="pointsApplied ? '{{ $total }}' : '{{ $originalTotal }}'">{{ $total }}</span>
            </div>

            @if($discountBadge && $showDiscount)
                <div x-show="pointsApplied" class="text-[10px] font-bold text-[#047857] truncate tracking-wide">
                    {{ $discountBadge }}
                </div>
            @endif
        </div>

        <!-- Right Action CTA Button (Dedicated 52px Touch Height) -->
        @if($btnHref !== '#' && $btnHref !== '')
            <a href="{{ $btnHref }}" 
               class="h-[52px] px-6 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-base rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                <span>{{ $btnText }}</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @else
            <button type="{{ $btnType }}" 
                    {{ $attributes }}
                    class="h-[52px] px-6 bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white font-bold text-base rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                <span>{{ $btnText }}</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif
    </div>
</aside>
