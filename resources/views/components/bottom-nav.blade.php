@props([
    'active' => 'home', // 'home' | 'catalog' | 'studio' | 'account'
])

<!-- Bottom Navigation Bar (Figma 102:2030) -->
<nav class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md shadow-[0px_-4px_16px_0px_rgba(15,23,42,0.06)] border-t border-slate-100 w-full">
    <div class="h-[74px] grid grid-cols-4 items-center px-2">
        <!-- 1. Beranda -->
        <a href="{{ route('home') }}" 
           class="flex flex-col items-center justify-center py-1 transition-colors {{ $active === 'home' ? 'text-[#f26b45]' : 'text-[#58413b] hover:text-[#191c1d]' }}">
            <div class="relative">
                <svg class="w-6 h-6 {{ $active === 'home' ? 'stroke-[2.5]' : 'stroke-2' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                @if($active === 'home')
                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-[#f26b45]"></span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1 tracking-tight">Beranda</span>
        </a>

        <!-- 2. Produk (Katalog) -->
        <a href="{{ route('catalog') }}" 
           class="flex flex-col items-center justify-center py-1 transition-colors {{ $active === 'catalog' ? 'text-[#f26b45]' : 'text-[#58413b] hover:text-[#191c1d]' }}">
            <div class="relative">
                <svg class="w-6 h-6 {{ $active === 'catalog' ? 'stroke-[2.5]' : 'stroke-2' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                @if($active === 'catalog')
                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-[#f26b45]"></span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1 tracking-tight">Produk</span>
        </a>

        <!-- 3. Inspirasi & Studio Desain -->
        <a href="{{ route('studio') }}" 
           class="flex flex-col items-center justify-center py-1 transition-colors {{ $active === 'studio' ? 'text-[#f26b45]' : 'text-[#58413b] hover:text-[#191c1d]' }}">
            <div class="relative">
                <svg class="w-6 h-6 {{ $active === 'studio' ? 'stroke-[2.5]' : 'stroke-2' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                @if($active === 'studio')
                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-[#f26b45]"></span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1 tracking-tight">Studio Desain</span>
        </a>

        <!-- 4. Akun -->
        <a href="{{ route('account.dashboard') }}" 
           class="flex flex-col items-center justify-center py-1 transition-colors {{ $active === 'account' ? 'text-[#f26b45]' : 'text-[#58413b] hover:text-[#191c1d]' }}">
            <div class="relative">
                <svg class="w-6 h-6 {{ $active === 'account' ? 'stroke-[2.5]' : 'stroke-2' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                @if($active === 'account')
                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-[#f26b45]"></span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1 tracking-tight">Akun</span>
        </a>
    </div>
</nav>
