<x-layouts.app title="Masuk Akun Kreator & Pelanggan">

    <x-navbar variant="subpage" title="Masuk Akun" :backUrl="route('home')" />

    <div class="px-6 py-8 flex-1 flex flex-col justify-center gap-6 pb-28"
         x-data="{
             email: '',
             password: '',
             showPassword: false,
             handleLogin() {
                 alert('Login berhasil sebagai ' + this.email + '!');
                 window.location.href = '{{ route('account.dashboard') }}';
             }
         }">

        <!-- Logo & Header (Figma 102:2935) -->
        <div class="text-center">
            <div class="w-12 h-12 rounded-2xl bg-[#f26b45] text-white text-2xl font-black mx-auto flex items-center justify-center shadow-md shadow-orange-500/30 mb-3">
                c
            </div>
            <h1 class="text-xl font-black text-[#191c1d]">Selamat Datang Kembali</h1>
            <p class="text-xs text-[#58413b] mt-1">Masuk untuk melanjutkan pesanan atau kelola tokomu</p>
        </div>

        <!-- Form Login -->
        <form @submit.prevent="handleLogin()" class="space-y-3.5">
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Email atau No. WhatsApp:</label>
                <input type="text" x-model="email" placeholder="budi.santoso@email.com" required class="w-full h-11 px-3 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-[#191c1d]">Kata Sandi:</label>
                    <a href="#" class="text-[11px] text-[#f26b45] font-semibold hover:underline">Lupa sandi?</a>
                </div>
                <div class="relative flex items-center">
                    <input :type="showPassword ? 'text' : 'password'" x-model="password" placeholder="••••••••" required class="w-full h-11 px-3 pr-10 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-slate-400 text-xs">
                        <span x-text="showPassword ? 'Sembunyi' : 'Lihat'"></span>
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/25 transition-all mt-2">
                Masuk ke Akun
            </button>
        </form>

        <div class="relative flex items-center justify-center">
            <hr class="w-full border-slate-200">
            <span class="absolute bg-[#f8f9fa] px-3 text-[11px] text-slate-400">atau</span>
        </div>

        <!-- Google OAuth Button -->
        <button type="button" 
                @click="alert('Simulasi Google OAuth!'); window.location.href = '{{ route('account.dashboard') }}';" 
                class="w-full h-11 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-xs transition-colors">
            <span>Masuk dengan Akun Google</span>
        </button>

        <p class="text-center text-xs text-[#58413b]">
            Belum punya akun? 
            <a href="{{ route('auth.register') }}" class="font-bold text-[#f26b45] hover:underline">Daftar sekarang</a>
        </p>

    </div>

</x-layouts.app>
