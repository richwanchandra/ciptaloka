<x-layouts.app title="Katalog Produk Custom">

    <!-- Top Navigation Bar -->
    <x-navbar variant="subpage" title="Katalog Produk" :backUrl="route('home')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-7"
         x-data="{
             selectedTab: '{{ $selectedCategory }}',
             searchQuery: '{{ $search }}',
         }">

        <!-- Search Bar with Filter Icon -->
        <div class="relative flex items-center">
            <svg class="absolute left-3.5 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" 
                   x-model="searchQuery" 
                   placeholder="Cari kaos, hoodie, mug, tumbler..." 
                   class="w-full h-11 pl-10 pr-10 bg-white rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#f26b45] focus:border-transparent outline-none shadow-xs">
            <button class="absolute right-3 text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
        </div>

        <!-- Category Filter Pills (Horizontal Scroll) -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
            <button @click="selectedTab = 'semua'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="selectedTab === 'semua' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-[#58413b] hover:bg-slate-50'">
                Semua Produk
            </button>
            <button @click="selectedTab = 'kaos'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="selectedTab === 'kaos' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-[#58413b] hover:bg-slate-50'">
                Kaos & Jaket
            </button>
            <button @click="selectedTab = 'mug'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="selectedTab === 'mug' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-[#58413b] hover:bg-slate-50'">
                Mug & Botol
            </button>
            <button @click="selectedTab = 'decor'" 
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all"
                    :class="selectedTab === 'decor' ? 'bg-[#f26b45] text-white shadow-xs' : 'bg-white border border-slate-200 text-[#58413b] hover:bg-slate-50'">
                Home Decor
            </button>
        </div>

        <!-- Product Grid (2 columns on mobile, 4 columns on tablet) (Figma 102:2454) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach ($products as $item)
                <div x-show="selectedTab === 'semua' || selectedTab === '{{ $item['category'] }}'" 
                     class="bg-white rounded-xl p-3 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-all">
                    <div>
                        <div class="aspect-square rounded-lg bg-slate-100 overflow-hidden relative mb-2">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded-md bg-white/90 backdrop-blur text-[9px] font-bold text-slate-700 shadow-xs">
                                Min {{ $item['min_order'] }}
                            </span>
                            @php $stock = $item['stock'] ?? null; @endphp
                            @if($stock && $stock['tracked'])
                                <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded-md text-[9px] font-bold shadow-xs
                                    {{ $stock['status'] === 'out' ? 'bg-red-600 text-white' : ($stock['status'] === 'low' ? 'bg-amber-400 text-amber-950' : 'bg-emerald-600 text-white') }}">
                                    {{ $stock['status'] === 'out' ? 'Stok Habis' : $stock['label'] }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-xs font-bold text-[#191c1d] line-clamp-2 leading-snug">
                            {{ $item['name'] }}
                        </h3>
                        <div class="flex items-center gap-1 text-[10px] text-amber-500 font-bold mt-1">
                            <span>★ {{ $item['rating'] }}</span>
                            <span class="text-slate-400 font-normal">Cetak DTF</span>
                        </div>
                    </div>

                    <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#f26b45]">{{ $item['price'] }}</span>
                        <a href="{{ route('products.show', ['slug' => $item['slug']]) }}"
                           class="px-2.5 py-1 rounded-lg text-[11px] font-bold shadow-xs
                               {{ ($item['stock']['in_stock'] ?? true) ? 'bg-[#f26b45] hover:bg-orange-600 text-white' : 'bg-slate-200 text-slate-500 hover:bg-slate-300' }}">
                            {{ ($item['stock']['in_stock'] ?? true) ? 'Kustom' : 'Lihat' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    @section('bottom-bar')
        <x-bottom-nav active="catalog" />
    @endsection

</x-layouts.app>
