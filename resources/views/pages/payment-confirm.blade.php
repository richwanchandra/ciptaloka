<x-layouts.app title="Konfirmasi Pembayaran Manual">

    <x-navbar variant="subpage" title="Konfirmasi Pembayaran" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             orderId: 'CPT-2026-001',
             bankName: 'BCA',
             accountHolder: 'Budi Santoso',
             transferAmount: '55000',
             receiptUploaded: false
         }">

        <!-- Banner Info (Figma 102:3562) -->
        <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-3.5 text-xs text-blue-900">
            <p class="font-bold mb-1">Sudah melakukan transfer manual via ATM / Bank Lain?</p>
            <p class="text-blue-700 leading-relaxed">
                Silakan upload foto bukti transfer Anda di bawah ini agar tim finance Ciptaloka dapat segera memverifikasi pesanan Anda.
            </p>
        </div>

        <!-- Form Konfirmasi -->
        <form @submit.prevent="alert('Bukti transfer berhasil dikirim! Tim finance kami akan memverifikasi dalam 15 menit.'); window.location.href = '{{ route('order.tracking', ['id' => 'CPT-2026-001']) }}';" 
              class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
            
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Pesanan / Invoice:</label>
                <input type="text" x-model="orderId" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45] font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Bank Tujuan Transfer:</label>
                <select x-model="bankName" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    <option value="BCA">BCA (Rekening PT Cipta Kreasi Digital)</option>
                    <option value="Mandiri">Bank Mandiri</option>
                    <option value="BNI">BNI</option>
                    <option value="BRI">BRI</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Pemilik Rekening Pengirim:</label>
                <input type="text" x-model="accountHolder" placeholder="Nama sesuai buku tabungan" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nominal yang Ditransfer (Rp):</label>
                <input type="number" x-model="transferAmount" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
            </div>

            <!-- Upload Bukti Struk -->
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Upload Bukti Transfer / Struk ATM:</label>
                <div @click="receiptUploaded = true" 
                     class="border-2 border-dashed rounded-xl p-4 text-center cursor-pointer transition-colors"
                     :class="receiptUploaded ? 'border-emerald-500 bg-emerald-50/30' : 'border-slate-200 hover:border-orange-300'">
                    <span x-show="!receiptUploaded" class="text-xs text-slate-500 block">Klik untuk memilih file struk / screenshot m-banking</span>
                    <span x-show="receiptUploaded" class="text-xs font-bold text-emerald-600 flex items-center justify-center gap-1">
                        ✓ Bukti_transfer_BCA.jpg terpilih
                    </span>
                </div>
            </div>

            <button type="submit" 
                    class="w-full h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition-all mt-2">
                Kirim Konfirmasi Pembayaran
            </button>
        </form>

    </div>

</x-layouts.app>
