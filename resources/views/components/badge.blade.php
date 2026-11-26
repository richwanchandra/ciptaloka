@props([
    'variant' => 'primary', // 'primary' | 'success' | 'warning' | 'info' | 'neutral'
    'size' => 'md', // 'sm' | 'md'
])

@php
    $variantClasses = match($variant) {
        'primary' => 'bg-[#ffdbd1] text-[#a93715]',
        'success' => 'bg-[#ecfdf5] text-[#047857]',
        'warning' => 'bg-amber-100 text-amber-800',
        'info' => 'bg-[#d1e4ff] text-[#0e629f]',
        'brand' => 'bg-[#f26b45] text-white',
        default => 'bg-slate-100 text-slate-700',
    };

    $sizeClasses = match($size) {
        'sm' => 'px-1.5 py-0.5 text-[10px]',
        default => 'px-2 py-0.5 text-[11px]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 font-bold rounded-full {$variantClasses} {$sizeClasses}"]) }}>
    {{ $slot }}
</span>
