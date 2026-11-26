@props([
    'variant' => 'primary', // 'primary' | 'secondary' | 'outline' | 'danger'
    'size' => 'md', // 'sm' | 'md' | 'lg'
    'href' => null,
    'type' => 'button',
])

@php
    $base = "inline-flex items-center justify-center font-bold transition-all active:scale-[0.98] cursor-pointer";
    
    $variants = match($variant) {
        'primary' => 'bg-[#f26b45] hover:bg-[#e0552f] active:bg-[#c94520] text-white shadow-md shadow-orange-500/20',
        'secondary' => 'bg-[#f3f4f5] hover:bg-slate-200 active:bg-slate-300 text-[#191c1d]',
        'outline' => 'bg-white border border-[#f26b45] text-[#f26b45] hover:bg-orange-50',
        'danger' => 'bg-[#ba1a1a] hover:bg-red-700 text-white',
        'subtle' => 'bg-[#ffdbd1] hover:bg-orange-200 text-[#a93715]',
        default => 'bg-[#f26b45] text-white',
    };

    $sizes = match($size) {
        'sm' => 'h-9 px-3 text-xs rounded-lg gap-1.5',
        'lg' => 'h-[52px] px-6 text-base rounded-xl gap-2',
        default => 'h-11 px-4 text-sm rounded-xl gap-2',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$variants} {$sizes}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$variants} {$sizes}"]) }}>
        {{ $slot }}
    </button>
@endif
