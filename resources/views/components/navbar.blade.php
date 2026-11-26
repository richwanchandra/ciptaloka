@props([
    'variant' => 'brand', // 'brand' | 'subpage'
    'title' => '',
    'backUrl' => null,
    'helpUrl' => null,
    'cartCount' => 1,
])

@if ($variant === 'brand')
    <!-- Brand Header (Figma 102:2010) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-[0px_1px_6px_0px_rgba(0,0,0,0.04)] w-full">
        <div class="h-16 flex items-center justify-between px-4">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-lg bg-[#f26b45] flex items-center justify-center text-white font-black text-base shadow-sm group-hover:scale-105 transition-transform">
                    c
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-xl tracking-tight text-[#f26b45] lowercase leading-none">ciptaloka</span>
                    <span class="text-[9px] font-semibold text-[#58413b] tracking-wider uppercase leading-tight">custom print</span>
                </div>
            </a>

            <!-- Right Action Icons -->
            <div class="flex items-center gap-1.5">
                <!-- Search Button -->
                <a href="{{ route('catalog') }}" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-700 hover:bg-slate-100 transition-colors" title="Pencarian Produk">
                    <svg class="w-5 h-5 text-[#58413b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </a>

                <!-- Cart Button with Badge -->
                <a href="{{ route('cart.index') }}" class="relative w-10 h-10 rounded-full flex items-center justify-center text-slate-700 hover:bg-slate-100 transition-colors" title="Keranjang Belanja">
                    <svg class="w-5 h-5 text-[#58413b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#f26b45] text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-sm"
                          x-text="cartCount">
                        {{ $cartCount }}
                    </span>
                </a>

                <!-- User Profile Avatar -->
                <a href="{{ route('account.dashboard') }}" class="w-8 h-8 ml-1 rounded-full bg-[#a93715] flex items-center justify-center text-white text-xs font-bold ring-2 ring-[#ffdbd1] hover:ring-[#f26b45] transition-all">
                    <span>U</span>
                </a>
            </div>
        </div>
    </header>
@else
    <!-- Subpage / Checkout Header (Figma 102:267) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-[0px_1px_6px_0px_rgba(0,0,0,0.04)] w-full">
        <div class="h-16 flex items-center justify-between px-4">
            <!-- Back Button -->
            <a href="{{ $backUrl ?? 'javascript:history.back()' }}" 
               class="w-10 h-10 rounded-full flex items-center justify-center text-[#191c1d] hover:bg-slate-100 active:bg-slate-200 transition-colors"
               title="Kembali">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <!-- Header Title -->
            <div class="flex-1 text-center px-2">
                <h1 class="text-base font-bold text-[#191c1d] truncate">
                    {{ $title }}
                </h1>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-1.5">
                <a href="{{ $helpUrl ?? route('support.contact') }}" 
                   class="w-10 h-10 rounded-full flex items-center justify-center text-[#58413b] hover:bg-slate-100 transition-colors" 
                   title="Bantuan">
                    <svg class="w-5 h-5 text-[#58413b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </a>
                
                <a href="{{ route('account.dashboard') }}" class="w-7 h-7 rounded-full bg-[#a93715] flex items-center justify-center text-white text-[11px] font-bold">
                    <span>U</span>
                </a>
            </div>
        </div>
    </header>
@endif
