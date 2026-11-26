@props([
    'padding' => 'p-4',
    'rounded' => 'rounded-xl',
])

<div {{ $attributes->merge(['class' => "bg-white {$rounded} {$padding} shadow-[0px_1px_2px_0px_rgba(0,0,0,0.05)] border border-slate-100"]) }}>
    {{ $slot }}
</div>
