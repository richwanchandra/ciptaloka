<x-layouts.app title="Masuk Akun Pelanggan Ciptaloka">

    <x-navbar variant="subpage" title="Masuk Akun" :backUrl="route('home')" />

    <div class="px-6 py-8 flex-1 flex flex-col justify-center gap-6 pb-28"
         x-data="{ showPassword: false }">

        <div class="text-center">
            <img src="{{ asset('images/ciptaloka-logo.png') }}" alt="Ciptaloka" class="h-9 w-auto mx-auto mb-3 object-contain">
            <h1 class="text-xl font-black text-[#191c1d]">Masuk Akun Pelanggan</h1>
            <p class="text-xs text-[#58413b] mt-1">Masuk untuk melanjutkan pesanan &amp; simpan desain ke akun</p>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('auth.login.post') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Email:</label>
                <input type="email" name="email" value="{{ old('email', 'budi@ciptaloka.com') }}" required
                       class="w-full h-11 px-3 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Kata Sandi:</label>
                <div class="relative flex items-center">
                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="••••••••" required
                           class="w-full h-11 px-3 pr-14 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-slate-400 text-xs">
                        <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                    </button>
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Demo akun: budi@ciptaloka.com / secret123</span>
            </div>

            <button type="submit"
                    class="w-full h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md transition-all mt-2">
                Masuk ke Akun
            </button>
        </form>

        <p class="text-center text-xs text-[#58413b]">
            Belum punya akun pelanggan?
            <a href="{{ route('account.dashboard') }}" class="font-bold text-[#f26b45] hover:underline">Daftar Sekarang</a>
        </p>
    </div>

</x-layouts.app>
