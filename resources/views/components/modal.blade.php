@props([
    'name', // Alpine variable name controlling show, e.g. 'showHelpModal'
    'title' => '',
])

<!-- Alpine.js Powered Modal Dialog -->
<div x-cloak 
     x-show="{{ $name }}" 
     class="relative z-50" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Backdrop Blur -->
    <div x-show="{{ $name }}" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
         @click="{{ $name }} = false"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto p-4 flex items-end sm:items-center justify-center">
        <div x-show="{{ $name }}" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
             class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-sm border border-slate-100">
            
            @if($title)
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#191c1d]">{{ $title }}</h3>
                    <button @click="{{ $name }} = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-full">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            <div class="p-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
