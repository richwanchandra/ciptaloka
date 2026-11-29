<x-layouts.app title="Alamat Pengiriman">

    <x-navbar variant="subpage" title="Alamat Pengiriman" :backUrl="route('cart.index')" />

    <div class="px-4 py-3 flex-1 flex flex-col gap-4 pb-28"
         x-data="{
             selectedAddressId: {{ Js::from($selectedAddressId) }},
             showAddAddressModal: {{ $addresses->isEmpty() || $errors->any() ? 'true' : 'false' }}
         }">

        <x-stepper :step="2" />

        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#191c1d]">Pilih Alamat Pengiriman</h3>
            <button type="button"
                    @click="showAddAddressModal = true"
                    class="text-xs font-bold text-[#f26b45] hover:underline flex items-center gap-1">
                <span>+ Tambah Baru</span>
            </button>
        </div>

        <form id="checkout-address-select-form" method="POST" action="{{ route('checkout.address.select') }}">
            @csrf
            <input type="hidden" name="address_id" :value="selectedAddressId">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @forelse ($addresses as $addr)
                    <label class="bg-white rounded-2xl p-4 shadow-sm border-2 cursor-pointer flex flex-col gap-2 transition-all block"
                           :class="Number(selectedAddressId) === {{ $addr->id }} ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-bold text-[#191c1d]">{{ $addr->recipient_name }}</span>
                                @if($addr->label)
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[9px] font-bold">{{ $addr->label }}</span>
                                @endif
                                @if ($addr->is_primary)
                                    <span class="px-2 py-0.5 rounded-full bg-[#ffdbd1] text-[#a93715] text-[9px] font-extrabold">Utama</span>
                                @endif
                            </div>
                            <input type="radio"
                                   name="address_choice"
                                   value="{{ $addr->id }}"
                                   x-model="selectedAddressId"
                                   class="w-4 h-4 text-[#f26b45] focus:ring-[#f26b45] accent-[#f26b45]">
                        </div>

                        <p class="text-xs text-[#58413b] leading-relaxed">
                            {{ $addr->full_address }}, {{ $addr->city }} {{ $addr->postal_code }}
                        </p>

                        <div class="flex items-center gap-1 text-[11px] text-slate-500 pt-1">
                            <span>📞 {{ $addr->phone }}</span>
                        </div>
                    </label>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-6 text-center border border-slate-100 text-xs text-slate-500">
                        Belum ada alamat tersimpan. Silakan tambahkan alamat pengiriman terlebih dahulu.
                    </div>
                @endforelse
            </div>

            @if($addresses->isNotEmpty())
            <div class="hidden md:flex justify-end mt-4">
                <button type="submit"
                        class="px-6 h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-md">
                    Lanjut ke Pengiriman →
                </button>
            </div>
            @endif
        </form>

        <!-- Add New Address Modal (DB-Backed) -->
        <x-modal name="showAddAddressModal" title="Tambah Alamat Pengiriman">
            <form method="POST" action="{{ route('checkout.address.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Label Alamat:</label>
                        <input type="text" name="label" value="{{ old('label', 'Rumah') }}" placeholder="Rumah / Kantor"
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Penerima:</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" placeholder="Budi Santoso" required
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Telepon / WhatsApp:</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+62 812..." required
                           class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#191c1d] mb-1">Alamat Lengkap:</label>
                    <textarea name="full_address" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan" required
                              class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">{{ old('full_address') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Kota / Kabupaten:</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="Kota Bandung" required
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#191c1d] mb-1">Kode Pos:</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="40162" required
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="hidden" name="is_primary" value="0">
                    <input type="checkbox" name="is_primary" value="1" class="rounded text-[#f26b45]">
                    Jadikan alamat utama
                </label>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="showAddAddressModal = false" class="px-4 py-2 border border-slate-200 text-xs font-bold rounded-lg text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#f26b45] text-white text-xs font-bold rounded-lg shadow-sm">Simpan ke Database</button>
                </div>
            </form>
        </x-modal>

    </div>

    @section('bottom-bar')
        <div class="block md:hidden">
            <x-sticky-dock total="Rp{{ number_format($subtotal, 0, ',', '.') }}"
                           originalTotal=""
                           discountBadge="Alamat Pengiriman Terpilih"
                           btnText="Lanjut ke Pengiriman"
                           btnType="submit"
                           form="checkout-address-select-form" />
        </div>
    @endsection

</x-layouts.app>
