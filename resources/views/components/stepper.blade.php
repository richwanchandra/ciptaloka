@props([
    'step' => 4, // 1: Keranjang, 2: Alamat, 3: Pengiriman, 4: Bayar
])

<!-- Standardized 4-Step Checkout Stepper (Figma 102:11) -->
<div class="bg-white drop-shadow-[0px_1px_1px_rgba(0,0,0,0.05)] p-3 rounded-xl w-full mb-3">
    <div class="relative flex items-center justify-between px-2 py-1">
        <!-- Progress Divider Line Background -->
        <div class="absolute left-6 right-6 top-[14px] h-[2px] bg-[#e7e8e9] -z-0"></div>
        
        <!-- Active Progress Divider Line -->
        <div class="absolute left-6 top-[14px] h-[2px] bg-[#f26b45] -z-0 transition-all duration-300"
             style="width: {{ $step == 1 ? '10%' : ($step == 2 ? '40%' : ($step == 3 ? '75%' : '90%')) }};"></div>

        <!-- Step 1: Keranjang -->
        <a href="{{ route('cart.index') }}" class="flex flex-col items-center group relative z-10">
            <div class="w-7 h-7 rounded-full flex items-center justify-center transition-all {{ $step >= 1 ? 'bg-[#f26b45] text-white' : 'bg-slate-200 text-slate-500' }}">
                @if($step > 1)
                    <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                @else
                    <span class="text-[12px] font-bold">1</span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1.5 {{ $step >= 1 ? 'text-[#f26b45]' : 'text-slate-400' }}">Keranjang</span>
        </a>

        <!-- Step 2: Alamat -->
        <a href="{{ route('checkout.address') }}" class="flex flex-col items-center group relative z-10">
            <div class="w-7 h-7 rounded-full flex items-center justify-center transition-all {{ $step > 2 ? 'bg-[#f26b45] text-white' : ($step == 2 ? 'bg-[#f26b45] text-white ring-4 ring-[#ffdbd1]' : 'bg-slate-200 text-slate-500') }}">
                @if($step > 2)
                    <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                @else
                    <span class="text-[12px] font-bold">2</span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1.5 {{ $step >= 2 ? 'text-[#f26b45]' : 'text-slate-400' }}">Alamat</span>
        </a>

        <!-- Step 3: Pengiriman -->
        <a href="{{ route('checkout.shipping') }}" class="flex flex-col items-center group relative z-10">
            <div class="w-7 h-7 rounded-full flex items-center justify-center transition-all {{ $step > 3 ? 'bg-[#f26b45] text-white' : ($step == 3 ? 'bg-[#f26b45] text-white ring-4 ring-[#ffdbd1]' : 'bg-slate-200 text-slate-500') }}">
                @if($step > 3)
                    <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                @else
                    <span class="text-[12px] font-bold">3</span>
                @endif
            </div>
            <span class="text-[11px] font-semibold mt-1.5 {{ $step >= 3 ? 'text-[#f26b45]' : 'text-slate-400' }}">Kirim</span>
        </a>

        <!-- Step 4: Bayar -->
        <a href="{{ route('checkout.payment') }}" class="flex flex-col items-center group relative z-10">
            <div class="w-7 h-7 rounded-full flex items-center justify-center transition-all {{ $step == 4 ? 'bg-[#f26b45] text-white ring-4 ring-[#ffdbd1]' : 'bg-slate-200 text-slate-500' }}">
                <span class="text-[12px] font-bold">4</span>
            </div>
            <span class="text-[11px] font-bold mt-1.5 {{ $step == 4 ? 'text-[#f26b45]' : 'text-slate-400' }}">Bayar</span>
        </a>
    </div>
</div>
