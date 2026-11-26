<x-layouts.app title="Alamat Pengiriman">

    <x-navbar variant="subpage" title="Alamat Pengiriman" :backUrl="route('cart.index')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             selectedAddressId: 1,
             showAddAddressModal: false,
             newAddress: { name: '', phone: '', address: '', postal: '' }
         }">

        <!-- Stepper (Step 2 Active) (Figma 102:4605) -->
        <x-stepper :step="2" />

        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#191c1d]">Pilih Alamat Pengiriman</h3>
            <button type="button" 
                    @click="showAddAddressModal = true" 
                    class="text-xs font-bold text-[#f26b45] hover:underline flex items-center gap-1">
                <span>+ Tambah Baru</span>
            </button>
        </div>

        <!-- Address List: 1 col on mobile, 2 cols on tablet -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach ($addresses as $addr)
                <label class="bg-white rounded-2xl p-4 shadow-sm border-2 cursor-pointer flex flex-col gap-2 transition-all block"
                       :class="selectedAddressId === {{ $addr['id'] }} ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#191c1d]">{{ $addr['name'] }}</span>
                            @if ($addr['is_primary'])
                                <span class="px-2 py-0.5 rounded-full bg-[#ffdbd1] text-[#a93715] text-[9px] font-extrabold">
                                    Utama
                                </span>
                            @endif
                        </div>
                        <input type="radio" 
                               name="address_choice" 
                               value="{{ $addr['id'] }}" 
                               x-model="selectedAddressId" 
                               class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                    </div>

                    <p class="text-xs text-[#58413b] leading-relaxed">
                        {{ $addr['address'] }}
                    </p>

                    <div class="flex items-center gap-1 text-[11px] text-slate-500 pt-1">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $addr['phone'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>

        <!-- Add Address Modal -->
        <x-modal name="showAddAddressModal" title="Tambah Alamat Baru">
            <form @submit.prevent="alert('Alamat baru disimpan!'); showAddAddressModal = false;" class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Penerima & Label:</label>
                    <input type="text" x-model="newAddress.name" placeholder="Misal: Rumah Ibu / Budi Santoso" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Telepon / WhatsApp:</label>
                    <input type="tel" x-model="newAddress.phone" placeholder="+62 8..." required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Alamat Lengkap:</label>
                    <textarea x-model="newAddress.address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="showAddAddressModal = false" class="px-4 py-2 border border-slate-200 text-xs font-bold rounded-lg text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-lg shadow-sm">Simpan Alamat</button>
                </div>
            </form>
        </x-modal>

    </div>

    @section('bottom-bar')
        <x-sticky-dock total="Rp59.000" 
                       originalTotal="" 
                       discountBadge="Alamat Pengiriman Terpilih" 
                       btnText="Lanjut ke Pengiriman" 
                       :btnHref="route('checkout.shipping')" />
    @endsection

</x-layouts.app>
