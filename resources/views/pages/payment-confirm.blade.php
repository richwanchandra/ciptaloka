<x-layouts.app title="Konfirmasi Pembayaran Manual">

    <x-navbar variant="subpage" title="Konfirmasi Pembayaran" :backUrl="route('home')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28"
         x-data="{ proofPreview: '' }">

        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-3.5 text-xs text-blue-900">
            <p class="font-bold mb-1">Upload Bukti Transfer Pembayaran</p>
            <p class="text-blue-700 leading-relaxed">
                Unggah foto bukti transfer agar Admin dapat memverifikasi pembayaran sebelum pesanan diproduksi dan dikirim.
            </p>
        </div>

        <form method="POST" action="{{ route('payment.confirm.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nomor Pesanan / Invoice:</label>
                @if($pendingOrders->isNotEmpty())
                    <select name="order_number" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold">
                        @foreach($pendingOrders as $po)
                            <option value="{{ $po->order_number }}" {{ ($order?->order_number === $po->order_number) ? 'selected' : '' }}>
                                #{{ $po->order_number }} — {{ $po->formatted_total }} ({{ $po->payment_status }})
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" name="order_number" value="{{ old('order_number', $order?->order_number ?? 'CPT-2026-001') }}" required
                           class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Bank Pengirim:</label>
                <select name="payment_sender_bank" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    <option value="BCA">BCA</option>
                    <option value="Mandiri">Bank Mandiri</option>
                    <option value="BNI">BNI</option>
                    <option value="BRI">BRI</option>
                    <option value="QRIS">QRIS / E-Wallet</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Pemilik Rekening Pengirim:</label>
                <input type="text" name="payment_sender_name" value="{{ old('payment_sender_name', $order?->shipping_recipient_name ?? 'Budi Santoso') }}" required
                       class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Nominal yang Ditransfer (Rp):</label>
                <input type="number" name="payment_transfer_amount" value="{{ old('payment_transfer_amount', $order?->total_amount ?? 55000) }}" required min="1000"
                       class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#191c1d] mb-1">Upload Bukti Transfer (JPG/PNG/WEBP):</label>
                <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required
                       @change="proofPreview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : ''"
                       class="block w-full text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-[#f26b45] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <img x-show="proofPreview" :src="proofPreview" class="mt-2 max-h-40 rounded-lg border border-slate-200 object-contain">
            </div>

            <button type="submit"
                    class="w-full h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md transition-all mt-2">
                Kirim Konfirmasi Pembayaran
            </button>
        </form>

    </div>

</x-layouts.app>
