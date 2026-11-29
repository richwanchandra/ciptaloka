<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Ciptaloka Mobile Prototype' }} - Ciptaloka</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ciptaloka-logo.png') }}">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Ciptaloka ThemeData CSS Tokens -->
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <style>
        {!! \App\Support\ThemeData::toCssVariables() !!}

        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        @if(request()->routeIs('studio', 'studio.preview'))
            @media (min-width: 1024px) {
                header[data-studio-layout],
                main[data-studio-layout] {
                    max-width: min(1200px, calc(100vw - 3rem)) !important;
                }
            }
        @endif
    </style>

    <!-- Tailwind CSS Standalone CDN Engine -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cipta-primary': '#f26b45',
                        'cipta-primary-hover': '#e0552f',
                        'cipta-primary-active': '#c94520',
                        'cipta-primary-light': '#ffdbd1',
                        'cipta-primary-subtle': '#fff3f0',
                        'cipta-dark': '#a93715',
                        'cipta-deep': '#3b0900',
                        'cipta-text-heading': '#191c1d',
                        'cipta-text-body': '#58413b',
                        'cipta-text-muted': '#8c716a',
                        'cipta-bg': '#f8f9fa',
                        'cipta-surface': '#ffffff',
                        'cipta-surface-subtle': '#f3f4f5',
                        'cipta-border': '#e7e8e9',
                        'cipta-divider': '#edeeef',
                        'cipta-teal': '#006972',
                        'cipta-green': '#047857',
                        'cipta-green-bg': '#ecfdf5',
                        'cipta-amber': '#b45309',
                        'cipta-blue': '#0e629f',
                        'cipta-red': '#ba1a1a',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        'cipta-card': '0px 1px 3px 0px rgba(0, 0, 0, 0.05)',
                        'cipta-card-hover': '0px 4px 12px -2px rgba(0, 0, 0, 0.08)',
                        'cipta-dock': '0px -4px 20px 0px rgba(0, 0, 0, 0.08)',
                        'cipta-float': '0px 10px 25px -5px rgba(242, 107, 69, 0.3)',
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="h-full bg-slate-900 text-[#191c1d] antialiased selection:bg-[#ffdbd1] selection:text-[#a93715]"
      x-data="{
          prototypeDrawer: false,
          viewportMode: localStorage.getItem('cipta_viewport') || 'mobile',
          setViewport(mode) {
              this.viewportMode = mode;
              localStorage.setItem('cipta_viewport', mode);
          },
          cartCount: 1,
          loyaltyPoints: 2450,
          usedPoints: 2000,
          pointsDiscount: 20000,
          selectedPaymentMethod: 'bca_va',
          pointsApplied: true,
          togglePoints() {
              this.pointsApplied = !this.pointsApplied;
          }
      }">

    <!-- Outer Presentation Container (Desktop Frame + Responsive Viewport) -->
    <div class="min-h-screen flex flex-col items-center justify-start lg:py-4 transition-all duration-300">
        
        <!-- Desktop Header Bar with Viewport Mode Switcher & All Screens Drawer -->
        <header class="w-full mb-3 px-4 hidden lg:flex items-center justify-between text-xs text-slate-300 transition-all duration-300"
                @if(request()->routeIs('studio', 'studio.preview')) data-studio-layout @endif
                :class="viewportMode === 'mobile' ? 'max-w-[420px]' : (viewportMode === 'tablet' ? 'max-w-[768px]' : 'max-w-5xl')">
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="inline-flex items-center px-2 py-1 rounded-lg bg-white shadow-xs">
                    <img src="{{ asset('images/ciptaloka-logo.png') }}" alt="Ciptaloka" class="h-4 w-auto object-contain">
                </a>
                <span class="px-2 py-0.5 rounded-full bg-slate-800 text-orange-400 font-semibold border border-slate-700">Figma 102:2</span>
            </div>

            <!-- Interactive Responsive Device Switcher -->
            <div class="flex items-center bg-slate-800 p-1 rounded-xl border border-slate-700 shadow-inner gap-1">
                <button type="button" 
                        @click="setViewport('mobile')"
                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold flex items-center gap-1.5 transition-all"
                        :class="viewportMode === 'mobile' ? 'bg-[#f26b45] text-white shadow-xs' : 'text-slate-400 hover:text-slate-200'">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Mobile (390px)</span>
                </button>
                <button type="button" 
                        @click="setViewport('tablet')"
                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold flex items-center gap-1.5 transition-all"
                        :class="viewportMode === 'tablet' ? 'bg-[#f26b45] text-white shadow-xs' : 'text-slate-400 hover:text-slate-200'">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Tablet (768px)</span>
                </button>
                <button type="button" 
                        @click="setViewport('fluid')"
                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold flex items-center gap-1.5 transition-all"
                        :class="viewportMode === 'fluid' ? 'bg-[#f26b45] text-white shadow-xs' : 'text-slate-400 hover:text-slate-200'">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Fluid</span>
                </button>
            </div>
            
            <div class="flex items-center gap-2">
                <button @click="prototypeDrawer = true" 
                        class="px-3 py-1.5 rounded-lg bg-orange-600 hover:bg-orange-500 text-white font-semibold flex items-center gap-1.5 shadow transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <span>27 Layar</span>
                </button>
            </div>
        </header>

        <!-- Main Responsive Canvas Shell -->
        <main class="w-full bg-[#f8f9fa] min-h-screen lg:min-h-[844px] lg:max-h-[920px] lg:rounded-[36px] shadow-2xl relative flex flex-col overflow-hidden lg:border-[8px] lg:border-slate-800 transition-all duration-300 ease-in-out"
              @if(request()->routeIs('studio', 'studio.preview')) data-studio-layout @endif
              :class="{
                  'max-w-[420px]': viewportMode === 'mobile',
                  'max-w-[768px]': viewportMode === 'tablet',
                  'max-w-5xl': viewportMode === 'fluid'
              }">
            
            <!-- Mobile/Tablet Status Notch Bar (Desktop decoration) -->
            <div class="hidden lg:flex items-center justify-between px-6 pt-3 pb-1 text-[11px] font-semibold text-slate-700 select-none bg-white/70 backdrop-blur z-50">
                <div class="flex items-center gap-2">
                    <span>09:41</span>
                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-slate-200 text-slate-600 uppercase font-bold"
                          x-text="viewportMode">mobile</span>
                </div>
                <div class="w-20 h-4 bg-slate-900 rounded-full mx-auto -mt-1"></div>
                <div class="flex items-center gap-1.5 text-slate-700">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3c-4.97 0-9 4.03-9 9 0 2.12.74 4.07 1.97 5.61L4.35 19.4c-.39.39-.39 1.02 0 1.41.39.39 1.02.39 1.41 0l1.9-1.9C9.22 19.98 10.57 20.5 12 20.5c4.97 0 9-4.03 9-9s-4.03-9-9-9z"/></svg>
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98A16.88 16.88 0 0012 4z"/></svg>
                    <div class="w-5 h-2.5 border border-slate-700 rounded-sm p-0.5 flex items-center">
                        <div class="h-full w-full bg-slate-800 rounded-2xs"></div>
                    </div>
                </div>
            </div>

            <!-- Page Content Slot -->
            <div class="flex-1 flex flex-col w-full relative overflow-y-auto no-scrollbar">
                {{ $slot }}
            </div>

            <!-- Optional Bottom Nav or Bottom Dock injected by view -->
            @yield('bottom-bar')

        </main>
    </div>

    <!-- Prototype All Screens Drawer -->
    <div x-cloak x-show="prototypeDrawer" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="prototypeDrawer" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"
             @click="prototypeDrawer = false"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <div class="flex min-h-full items-center justify-center text-center sm:p-0">
                <div x-show="prototypeDrawer" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-200">
                    
                    <div class="bg-gradient-to-r from-[#f26b45] to-[#a93715] px-6 py-4 flex items-center justify-between text-white">
                        <div>
                            <h3 class="text-lg font-bold">Peta Layar Prototype Ciptaloka</h3>
                            <p class="text-xs text-orange-100">Jelajahi alur end-to-end dari Figma Mobile Flow</p>
                        </div>
                        <button @click="prototypeDrawer = false" class="p-1 rounded-full hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 max-h-[70vh] overflow-y-auto space-y-6">
                        <!-- Group 1 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">01 • Jelajah & Pilih Produk</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('home') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">01</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Beranda</div>
                                        <div class="text-[11px] text-slate-500">Hero, Kategori, Favorit</div>
                                    </div>
                                </a>
                                <a href="{{ route('catalog') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">02</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Katalog Produk</div>
                                        <div class="text-[11px] text-slate-500">Grid produk, Filter & Cari</div>
                                    </div>
                                </a>
                                <a href="{{ route('products.show', ['slug' => 'kaos-redmango']) }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">03</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Detail Produk RedMango</div>
                                        <div class="text-[11px] text-slate-500">Specs, Varian, Mockup Preview</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Group 2 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">02 • Personalisasi & Studio Desain</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('studio') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 font-bold text-xs flex items-center justify-center">04</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Studio Desain Online</div>
                                        <div class="text-[11px] text-slate-500">Interactive Canvas & 300 DPI Area</div>
                                    </div>
                                </a>
                                <a href="{{ route('studio.preview') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 font-bold text-xs flex items-center justify-center">13</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Pratinjau & Simpan Desain</div>
                                        <div class="text-[11px] text-slate-500">Validasi area cetak & review</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Group 3 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">03 • Checkout Multi-Step & Tukar Poin</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('cart.index') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">05</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Keranjang Belanja</div>
                                        <div class="text-[11px] text-slate-500">Item list, qty counter, voucher</div>
                                    </div>
                                </a>
                                <a href="{{ route('cart.empty') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center">33</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Keranjang Kosong</div>
                                        <div class="text-[11px] text-slate-500">Empty state illustration</div>
                                    </div>
                                </a>
                                <a href="{{ route('checkout.address') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">06</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Checkout: Input Alamat</div>
                                        <div class="text-[11px] text-slate-500">Pilih / Tambah Alamat Pengiriman</div>
                                    </div>
                                </a>
                                <a href="{{ route('checkout.shipping') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">07</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Checkout: Opsi Pengiriman</div>
                                        <div class="text-[11px] text-slate-500">JNE, SiCepat, Asuransi</div>
                                    </div>
                                </a>
                                <a href="{{ route('checkout.payment') }}" class="p-3 rounded-xl border-2 border-[#f26b45] bg-orange-50/40 hover:bg-orange-50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-[#f26b45] text-white font-bold text-xs flex items-center justify-center">08</span>
                                    <div>
                                        <div class="text-xs font-bold text-[#a93715]">Metode Bayar & Tukar Poin (Figma Core)</div>
                                        <div class="text-[11px] text-slate-600">VA, QRIS, Kartu, Poin Cipta Toggle</div>
                                    </div>
                                </a>
                                <a href="{{ route('checkout.summary') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-[#f26b45] font-bold text-xs flex items-center justify-center">10</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Ringkasan & Konfirmasi</div>
                                        <div class="text-[11px] text-slate-500">Final review breakdown</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Group 4 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">04 • Hasil Pembayaran & Pelacakan Order</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('payment.pending') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center">08b</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Menunggu Pembayaran</div>
                                        <div class="text-[11px] text-slate-500">BCA Virtual Account Timer</div>
                                    </div>
                                </a>
                                <a href="{{ route('payment.success') }}" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">11</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Pembayaran Berhasil</div>
                                        <div class="text-[11px] text-slate-500">Verifikasi instan terkonfirmasi</div>
                                    </div>
                                </a>
                                <a href="{{ route('payment.failed') }}" class="p-3 rounded-xl border border-slate-200 hover:border-red-500 hover:bg-red-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-red-100 text-red-700 font-bold text-xs flex items-center justify-center">12</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Pembayaran Gagal</div>
                                        <div class="text-[11px] text-slate-500">Waktu habis / Coba lagi</div>
                                    </div>
                                </a>
                                <a href="{{ route('order.tracking', ['id' => 'CPT-2026-001']) }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 font-bold text-xs flex items-center justify-center">50</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Pelacakan Status Pesanan</div>
                                        <div class="text-[11px] text-slate-500">Timeline sablon, QC & pengiriman</div>
                                    </div>
                                </a>
                                <a href="{{ route('payment.confirm') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">47</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Konfirmasi Pembayaran Manual</div>
                                        <div class="text-[11px] text-slate-500">Upload bukti transfer bank</div>
                                    </div>
                                </a>
                                <a href="{{ route('order.check') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">49</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Cek Status Order Publik</div>
                                        <div class="text-[11px] text-slate-500">Input No Order & Email</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Group 5 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">05 • Akun, Komplain & Layanan Pelanggan</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('account.dashboard') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">09</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Akun Saya & Dashboard</div>
                                        <div class="text-[11px] text-slate-500">Profil, Poin & Menu</div>
                                    </div>
                                </a>
                                <a href="{{ route('points.info') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center">08p</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Loyalty Poin Cipta</div>
                                        <div class="text-[11px] text-slate-500">Info saldo & cara tukar</div>
                                    </div>
                                </a>
                                <a href="{{ route('account.orders') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">16</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Riwayat Pesanan Saya</div>
                                        <div class="text-[11px] text-slate-500">Semua tab status transaksi</div>
                                    </div>
                                </a>
                                <a href="{{ route('notifications') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">17</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Notifikasi</div>
                                        <div class="text-[11px] text-slate-500">Update produksi & voucher</div>
                                    </div>
                                </a>
                                <a href="{{ route('support.complaint') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-red-100 text-red-700 font-bold text-xs flex items-center justify-center">75</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Pusat Komplain & Retur</div>
                                        <div class="text-[11px] text-slate-500">Garansi cetak 100%</div>
                                    </div>
                                </a>
                                <a href="{{ route('support.complaint.create') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-red-100 text-red-700 font-bold text-xs flex items-center justify-center">15</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Form Pengajuan Komplain</div>
                                        <div class="text-[11px] text-slate-500">Foto bukti & refund request</div>
                                    </div>
                                </a>
                                <a href="{{ route('support.return.status') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-red-100 text-red-700 font-bold text-xs flex items-center justify-center">38</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Status Pengajuan Retur</div>
                                        <div class="text-[11px] text-slate-500">Progress bar & tiket admin</div>
                                    </div>
                                </a>
                                <a href="{{ route('support.contact') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 font-bold text-xs flex items-center justify-center">76</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Hubungi Kami & Bantuan</div>
                                        <div class="text-[11px] text-slate-500">WhatsApp live & FAQ</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Group 6 -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">06 • Autentikasi Pelanggan</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <a href="{{ route('auth.login') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">53</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Masuk Akun</div>
                                        <div class="text-[11px] text-slate-500">Email, kata sandi, Google</div>
                                    </div>
                                </a>
                                <a href="{{ route('auth.register') }}" class="p-3 rounded-xl border border-slate-200 hover:border-[#f26b45] hover:bg-orange-50/50 transition-all flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">54</span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">Daftar Akun Pelanggan</div>
                                        <div class="text-[11px] text-slate-500">Buat akun & mulai belanja</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-3 border-t border-slate-200 text-right">
                        <button @click="prototypeDrawer = false" class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100 transition-colors">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Floating Mobile Quick Switcher Trigger (visible on mobile / touch) -->
    <button @click="prototypeDrawer = true" 
            class="fixed bottom-24 right-4 z-40 lg:hidden w-12 h-12 rounded-full bg-[#f26b45] text-white shadow-xl flex items-center justify-center border-2 border-white hover:bg-orange-600 transition-transform active:scale-95">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
        </svg>
    </button>

    @stack('scripts')
</body>
</html>
