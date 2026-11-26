<x-layouts.app title="Daftar Akun Kreator Ciptaloka">

    <x-navbar variant="subpage" title="Daftar Akun Kreator" :backUrl="route('auth.login')" />

    <div class="px-6 py-6 flex-1 flex flex-col gap-5 pb-28"
         x-data="{
             storeName: '',
             email: '',
             whatsapp: '',
             subdomain: '',
             agreeTerms: false,
             handleRegister() {
                 if(!this.agreeTerms) {
                     alert('Mohon setujui syarat & ketentuan kreator terlebih dahulu.');
                     return;
                 }
                 alert('Pendaftaran Kreator Berhasil! Toko ' + this.storeName + ' siap dibuka.');
                 window.location.href = '{{ route('account.dashboard') }}';
             }
         }">

        <!-- Banner Kreator (Figma 102:2698) -->
        <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 rounded-2xl p-5 text-white shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-300">Creator Partner</span>
            <h1 class="text-base font-black mt-1">Buka Toko Merchandise Sendiri</h1>
            <p class="text-xs text-purple-200 mt-1 leading-relaxed">
                Upload karya desainmu, tetapkan royalti keuntungan, dan biarkan sistem Ciptaloka mencetak serta mengirimkannya ke pembelimu.
            </p>
        </div>

        <!-- Form Pendaftaran -->
        <form @submit.prevent="handleRegister()" class="space-y-3">
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Toko / Brand:</label>
                <input type="text" x-model="storeName" placeholder="Contoh: ArtStation Studio" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Alamat Email Aktif:</label>
                <input type="email" x-model="email" placeholder="kreator@email.com" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor WhatsApp Aktif:</label>
                <input type="tel" x-model="whatsapp" placeholder="+62 8..." required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] shadow-xs">
            </div>

            <!-- Terms -->
            <div class="flex items-start gap-2 pt-1">
                <input type="checkbox" id="terms" x-model="agreeTerms" class="mt-0.5 w-4 h-4 text-[#f26b45] rounded-sm focus:ring-[#f26b45] accent-[#f26b45]">
                <label for="terms" class="text-[11px] text-[#58413b] cursor-pointer">
                    Saya menyetujui Ketentuan Layanan Kreator dan menjamin karya yang diunggah bebas dari pelanggaran hak cipta.
                </label>
            </div>

            <button type="submit" 
                    class="w-full h-12 bg-purple-900 hover:bg-purple-800 text-white font-bold text-xs rounded-xl shadow-md shadow-purple-900/30 transition-all mt-2">
                Buka Toko Kreator Gratis
            </button>
        </form>

        <p class="text-center text-xs text-[#58413b]">
            Sudah terdaftar? 
            <a href="{{ route('auth.login') }}" class="font-bold text-[#f26b45] hover:underline">Masuk di sini</a>
        </p>

    </div>

</x-layouts.app>
