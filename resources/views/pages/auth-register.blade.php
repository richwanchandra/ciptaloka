<x-layouts.app title="Daftar Akun Pelanggan Ciptaloka">

    <x-navbar variant="subpage" title="Daftar Pelanggan" :backUrl="route('home')" />

    <div class="px-6 py-6 flex-1 flex flex-col gap-5 pb-28">

        <div class="text-center">
            <img src="{{ asset('images/ciptaloka-logo.png') }}" alt="Ciptaloka" class="h-8 w-auto mx-auto object-contain">
        </div>

        <div class="bg-gradient-to-r from-[#f26b45] via-[#e0552f] to-[#a93715] rounded-2xl p-5 text-white shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-100">Portal Pelanggan Ciptaloka</span>
            <h1 class="text-base font-black mt-1">Daftar Akun Pelanggan</h1>
            <p class="text-xs text-orange-50 mt-1 leading-relaxed">
                Buat akun untuk memesan produk custom, menyimpan desain, dan mengumpulkan bonus 500 Poin Cipta.
            </p>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('auth.register.post') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Lengkap:</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina Pratiwi" required
                       class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Alamat Email Aktif:</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="rina@email.com" required
                       class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor WhatsApp:</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+62 812..." required
                       class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Kata Sandi:</label>
                    <input type="password" name="password" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Konfirmasi Sandi:</label>
                    <input type="password" name="password_confirmation" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div class="flex items-start gap-2 pt-1">
                <input type="checkbox" id="terms" name="agree_terms" value="1" required class="mt-0.5 w-4 h-4 accent-[#f26b45]">
                <label for="terms" class="text-[11px] text-[#58413b]">
                    Saya menyetujui Ketentuan Layanan Ciptaloka.
                </label>
            </div>

            <button type="submit"
                    class="w-full h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md mt-2">
                Daftar &amp; Dapatkan 500 Poin
            </button>
        </form>

        <p class="text-center text-xs text-[#58413b]">
            Sudah punya akun?
            <a href="{{ route('auth.login') }}" class="font-bold text-[#f26b45] hover:underline">Masuk di sini</a>
        </p>

    </div>

</x-layouts.app>
