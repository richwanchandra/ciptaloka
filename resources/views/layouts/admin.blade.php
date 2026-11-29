<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – Ciptaloka Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ciptaloka-logo.png') }}">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary:   { DEFAULT: '#F26B45', dark: '#D95A36', light: '#FDE8E1' },
                    sidebar:   '#191C1D',
                    teal:      { DEFAULT: '#006972', light: '#E0F2F1' },
                    'cipta-orange': '#F26B45',
                    'cipta-dark':   '#191C1D',
                    'cipta-teal':   '#006972',
                }
            }
        }
    }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Lucide Icons (shadcn/ui icon set) -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) lucide.createIcons();
        });
    </script>
    <style type="text/tailwindcss">
        [x-cloak] { display: none !important; }

        /* Sidebar links */
        .sidebar-link { @apply relative flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all duration-150; }
        .sidebar-link i { @apply shrink-0 transition-transform duration-200 ease-out; }
        .sidebar-link:hover i { @apply scale-110; }
        .sidebar-link.active { @apply bg-orange-50 text-primary font-semibold; }
        .sidebar-link.active:hover { @apply bg-orange-50 text-primary; }
        .sidebar-link.active i { @apply text-primary; }
        .sidebar-link.active::before { content: ''; @apply absolute -left-3 top-1/2 -translate-y-1/2 w-1.5 h-7 bg-primary rounded-r-full; }
        .sidebar-section { @apply px-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 mt-1; }

        /* Custom scrollbar for sidebar */
        aside::-webkit-scrollbar { width: 4px; }
        aside::-webkit-scrollbar-track { background: transparent; }
        aside::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
        aside::-webkit-scrollbar-thumb:hover { background: #d1d5db; }

        /* Smooth card hover */
        .card-hover { @apply transition-all duration-200 hover:shadow-md hover:-translate-y-0.5; }
    </style>
    @stack('head')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" x-cloak
         class="fixed inset-0 z-20 bg-black/50 lg:hidden"
         @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside
        class="fixed inset-y-0 left-0 z-30 w-64 xl:w-72 flex flex-col bg-white border-r border-gray-100 shadow-sm transform transition-transform duration-300 ease-in-out
               lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
        <!-- Logo -->
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-start gap-1 px-5 py-4 border-b border-gray-100">
            <img src="{{ asset('images/ciptaloka-logo.png') }}" alt="Ciptaloka" class="h-7 w-auto object-contain">
            <span class="text-gray-400 text-[11px] font-medium tracking-wide">Back-Office • Platform Produksi</span>
        </a>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-5">

            {{-- Ringkasan & Analitik --}}
            <div>
                <p class="sidebar-section">Ringkasan &amp; Analitik</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Ikhtisar</span>
                    </a>
                </div>
            </div>

            {{-- Pesanan & Produksi --}}
            <div>
                <p class="sidebar-section">Pesanan &amp; Produksi</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.orders.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.orders.*') && !request('status') && !request('payment_status') ? 'active' : '' }}">
                        <i data-lucide="clipboard-list" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Semua Pesanan</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600">{{ $adminCounts['all_orders'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['payment_status' => 'waiting_verification']) }}"
                       class="sidebar-link {{ request()->routeIs('admin.orders.*') && request('payment_status') === 'waiting_verification' ? 'active' : '' }}">
                        <i data-lucide="badge-check" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Verifikasi Bayar</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ ($adminCounts['waiting_verification'] ?? 0) > 0 ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">{{ $adminCounts['waiting_verification'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'in_production']) }}"
                       class="sidebar-link {{ request()->routeIs('admin.orders.*') && request('status') === 'in_production' ? 'active' : '' }}">
                        <i data-lucide="printer" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Antrean Cetak DTF</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">{{ $adminCounts['in_production'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
                       class="sidebar-link {{ request()->routeIs('admin.orders.*') && request('status') === 'shipped' ? 'active' : '' }}">
                        <i data-lucide="package" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Pengemasan &amp; Ekspedisi</span>
                    </a>
                    <a href="{{ route('admin.support.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                        <i data-lucide="message-square-warning" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Retur &amp; Komplain</span>
                    </a>
                </div>
            </div>

            {{-- Katalog & Asset --}}
            <div>
                <p class="sidebar-section">Katalog &amp; Asset</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.products.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i data-lucide="package-2" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Daftar Produk</span>
                    </a>
                    <a href="{{ route('admin.stock.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
                        <i data-lucide="warehouse" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Manajemen Stok</span>
                        @if(($adminCounts['low_stock'] ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ ($adminCounts['out_of_stock'] ?? 0) > 0 ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700' }}">
                                {{ $adminCounts['low_stock'] }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i data-lucide="tags" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Kategori</span>
                    </a>
                    <a href="{{ route('admin.studio-assets.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.studio-assets.*') ? 'active' : '' }}">
                        <i data-lucide="sparkles" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Aset &amp; Clipart</span>
                    </a>
                    <a href="{{ route('admin.device-models.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.device-models.*') ? 'active' : '' }}">
                        <i data-lucide="smartphone" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Tipe Perangkat</span>
                    </a>
                </div>
            </div>

            {{-- Pengguna --}}
            <div>
                <p class="sidebar-section">Pengguna</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.users.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i data-lucide="users" class="w-5 h-5 text-gray-400"></i>
                        <span class="flex-1">Pelanggan</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Bottom: User & Logout -->
        <div class="border-t border-gray-100 px-3 py-4 bg-gray-50/50">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-gray-800 text-sm font-medium truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-gray-400 text-xs truncate">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? '')) }}</div>
                </div>
            </div>
            <div class="space-y-1">
                <a href="{{ route('home') }}" target="_blank"
                   class="sidebar-link">
                    <i data-lucide="external-link" class="w-5 h-5 text-gray-400"></i>
                    <span class="flex-1">Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="sidebar-link w-full text-red-500 hover:bg-red-50 hover:text-red-600">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span class="flex-1 text-left">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main wrapper -->
    <div class="lg:pl-64 xl:pl-72 flex flex-col min-h-screen bg-gray-50">

        <!-- Top Header -->
        <header class="sticky top-0 z-10 bg-white border-b border-gray-100">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-4">
                    <!-- Mobile hamburger + logo -->
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="lg:hidden inline-flex items-center">
                        <img src="{{ asset('images/ciptaloka-logo.png') }}" alt="Ciptaloka" class="h-5 w-auto object-contain">
                    </a>
                    <!-- Breadcrumb -->
                    <nav class="text-sm text-gray-500">
                        @yield('breadcrumb', '<span>Dashboard</span>')
                    </nav>
                </div>
                <!-- Right: role badge + avatar -->
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide
                        {{ auth()->user()->role === 'super_admin' ? 'bg-purple-50 text-purple-600' :
                           (auth()->user()->role === 'admin' ? 'bg-orange-50 text-orange-600' : 'bg-teal-50 text-teal-600') }}">
                        {{ str_replace('_', ' ', auth()->user()->role ?? '') }}
                    </span>
                    <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-4 sm:px-6 lg:px-8 xl:px-10 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 text-sm">
                    <i data-lucide="circle-check" class="w-4 h-4 shrink-0"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-4 flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 xl:px-10 py-6 lg:py-8">
            <div class="w-full max-w-[1600px] mx-auto">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 px-6 lg:px-8 xl:px-10 py-3 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Ciptaloka Admin Panel &mdash; v1.0
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
