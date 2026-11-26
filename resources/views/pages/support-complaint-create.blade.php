<x-layouts.app title="Pengajuan Komplain & Refund">

    <x-navbar variant="subpage" title="Form Pengajuan Komplain" :backUrl="route('support.complaint')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             orderId: 'CPT-2026-001',
             issueCategory: 'salah_cetak',
             solutionChoice: 'cetak_ulang',
             description: '',
             photoUploaded: false,
             submitComplaint() {
                 alert('Pengajuan komplain berhasil dikirim! Tim Quality Control akan meninjau dalam 1x24 jam.');
                 window.location.href = '{{ route('support.return.status') }}/TKT-8849201';
             }
         }">

        <!-- Form Pengajuan Komplain (Figma 167:6824) -->
        <form @submit.prevent="submitComplaint()" class="space-y-4">
            
            <!-- Pilih Item Bermasalah -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">1. Informasi Pesanan</h3>
                
                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Nomor Pesanan:</label>
                    <input type="text" x-model="orderId" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Kategori Masalah:</label>
                    <select x-model="issueCategory" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                        <option value="salah_cetak">Hasil Cetak Salah / Warna Belang</option>
                        <option value="rusak">Kain Robek / Jahitan Lepas</option>
                        <option value="salah_ukuran">Salah Ukuran / Salah Warna Kaos</option>
                        <option value="kurang">Jumlah Barang Kurang</option>
                    </select>
                </div>
            </div>

            <!-- Solusi yang Diinginkan -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">2. Solusi yang Diharapkan</h3>
                
                <div class="grid grid-cols-2 gap-2">
                    <label class="p-3 border-2 rounded-xl cursor-pointer text-center transition-all block"
                           :class="solutionChoice === 'cetak_ulang' ? 'border-[#f26b45] bg-[#fff6f3] text-[#f26b45] font-bold' : 'border-slate-200 text-slate-700'">
                        <input type="radio" name="solution" value="cetak_ulang" x-model="solutionChoice" class="sr-only">
                        <span class="text-xs block">Cetak Ulang Gratis</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">Dikirim prioritas kilat</span>
                    </label>

                    <label class="p-3 border-2 rounded-xl cursor-pointer text-center transition-all block"
                           :class="solutionChoice === 'refund' ? 'border-[#f26b45] bg-[#fff6f3] text-[#f26b45] font-bold' : 'border-slate-200 text-slate-700'">
                        <input type="radio" name="solution" value="refund" x-model="solutionChoice" class="sr-only">
                        <span class="text-xs block">Pengembalian Dana (Refund)</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">Kembali 100%</span>
                    </label>
                </div>
            </div>

            <!-- Bukti Foto & Keterangan -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">3. Detail & Bukti Foto</h3>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Penjelasan Kendala:</label>
                    <textarea x-model="description" rows="3" placeholder="Jelaskan secara singkat bagian yang cacat atau tidak sesuai..." required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Foto Bukti Kerusakan:</label>
                    <div @click="photoUploaded = true" 
                         class="border-2 border-dashed rounded-xl p-4 text-center cursor-pointer transition-colors"
                         :class="photoUploaded ? 'border-emerald-500 bg-emerald-50/30' : 'border-slate-200 hover:border-orange-300'">
                        <span x-show="!photoUploaded" class="text-xs text-slate-500 block">Ambil foto / upload dari galeri</span>
                        <span x-show="photoUploaded" class="text-xs font-bold text-emerald-600 flex items-center justify-center gap-1">
                            ✓ foto_bukti_cacat_cetak.jpg terpilih
                        </span>
                    </div>
                </div>
            </div>

            <!-- CTA • Kirim Pengajuan (Figma 167:6836) -->
            <button type="submit" 
                    class="w-full h-12 bg-[#ba1a1a] hover:bg-red-700 text-white font-bold text-xs rounded-xl shadow-md shadow-red-500/20 transition-all flex items-center justify-center gap-2">
                <span>Kirim Pengajuan Komplain</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

    </div>

</x-layouts.app>
