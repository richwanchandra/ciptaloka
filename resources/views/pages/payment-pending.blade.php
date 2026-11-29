<x-layouts.app title="Pembayaran & Upload Bukti Transfer">

    <x-navbar variant="subpage" title="Pembayaran Pesanan" :backUrl="route('account.orders')" />

    <div class="px-4 py-4 flex-1 pb-28 md:pb-8"
         x-data="{
             copied: false,
             vaNumber: {{ Js::from($order?->va_number ?? '8849 2010 3982 1102') }},
             proofPreview: '',
             copyVa() {
                 navigator.clipboard.writeText(this.vaNumber.replace(/\s/g, ''));
                 this.copied = true;
                 setTimeout(() => this.copied = false, 2500);
             }
         }">

        @if(session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if($order)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 items-start">

            <!-- LEFT COLUMN: Order Info & Payment Target -->
            <div class="flex flex-col gap-4">
                @php
                    $isPaid = $order->payment_status === 'paid';
                    $isWaiting = $order->payment_status === 'waiting_verification';
                    $isRejected = $order->payment_status === 'rejected';
                @endphp

                <div class="rounded-2xl p-4 text-white shadow-md flex items-center justify-between
                    {{ $isPaid ? 'bg-gradient-to-r from-emerald-600 to-teal-600' : ($isWaiting ? 'bg-gradient-to-r from-blue-600 to-indigo-600' : ($isRejected ? 'bg-gradient-to-r from-red-600 to-rose-600' : 'bg-gradient-to-r from-amber-500 to-orange-500')) }}">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wide opacity-90">
                            Pesanan #{{ $order->order_number }}
                        </span>
                        <div class="text-base font-black mt-0.5">
                            @if($isPaid)
                                Pembayaran Terverifikasi Lunas ✓
                            @elseif($isWaiting)
                                Bukti Terkirim • Menunggu Verifikasi Admin
                            @elseif($isRejected)
                                Bukti Ditolak • Mohon Upload Ulang
                            @else
                                Menunggu Pembayaran &amp; Bukti Transfer
                            @endif
                        </div>
                    </div>
                </div>

                @if($isRejected && $order->payment_rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-2xl p-3.5 text-xs text-red-700">
                    <strong>Alasan Penolakan Admin:</strong> {{ $order->payment_rejection_reason }}
                </div>
                @endif

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span class="text-xs font-bold text-[#191c1d] uppercase">{{ str_replace('_', ' ', $order->payment_method ?? 'BCA VA') }}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isWaiting ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                        </span>
                    </div>

                    <div>
                        <span class="text-[11px] text-slate-500 block">Nomor Rekening / Virtual Account:</span>
                        <div class="flex items-center justify-between mt-1 bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <span class="font-mono text-base font-black text-[#191c1d] tracking-wider" x-text="vaNumber"></span>
                            <button type="button" @click="copyVa()"
                                    class="px-3 py-1 bg-[#f26b45] hover:bg-orange-600 text-white text-xs font-bold rounded-lg">
                                <span x-text="copied ? 'Tersalin! ✓' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>

                    <div class="pt-1 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Total Pembayaran:</span>
                        <span class="text-lg font-black text-[#f26b45]">{{ $order->formatted_total }}</span>
                    </div>

                    @if($order->formatted_shipping_address)
                    <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500">
                        <strong class="text-slate-700 block">Alamat Pengiriman:</strong>
                        {{ $order->shipping_recipient_name }} ({{ $order->shipping_phone }})<br>
                        {{ $order->formatted_shipping_address }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT COLUMN: Real Image Upload Bukti Pembayaran -->
            <div class="flex flex-col gap-4">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                    <h4 class="text-sm font-bold text-[#191c1d]">Upload Bukti Pembayaran</h4>
                    <p class="text-xs text-[#58413b]">
                        Unggah foto struk / screenshot bukti transfer agar <strong>Admin</strong> dapat memverifikasi pesanan sebelum pakaian dicetak dan dikirim.
                    </p>

                    @if($order->payment_proof_url)
                        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3 space-y-2">
                            <span class="text-[11px] font-bold text-blue-800 block">Bukti Transfer Terunggah:</span>
                            <img src="{{ $order->payment_proof_url }}" alt="Bukti Pembayaran" class="max-h-48 rounded-lg border border-slate-200 object-contain">
                            <div class="text-[11px] text-slate-600">
                                {{ $order->payment_sender_bank }} • a.n {{ $order->payment_sender_name }} • Rp{{ number_format((int) $order->payment_transfer_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payment.upload-proof', $order->order_number) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Bank / E-Wallet Pengirim:</label>
                            <select name="payment_sender_bank" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                                @foreach(['BCA','Mandiri','BNI','BRI','QRIS / GoPay','OVO / DANA'] as $bk)
                                    <option value="{{ $bk }}" {{ old('payment_sender_bank', $order->payment_sender_bank) === $bk ? 'selected' : '' }}>{{ $bk }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Nama Pemilik Rekening Pengirim:</label>
                            <input type="text" name="payment_sender_name" value="{{ old('payment_sender_name', $order->payment_sender_name ?? $order->shipping_recipient_name) }}" required
                                   class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Nominal Transfer (Rp):</label>
                            <input type="number" name="payment_transfer_amount" value="{{ old('payment_transfer_amount', $order->payment_transfer_amount ?: $order->total_amount) }}" required min="1000"
                                   class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#191c1d] mb-1">Foto Bukti Transfer (JPG, PNG, WEBP):</label>
                            <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required
                                   @change="proofPreview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : ''"
                                   class="block w-full text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-[#f26b45] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                            <img x-show="proofPreview" :src="proofPreview" class="mt-2 max-h-40 rounded-lg border border-slate-200 object-contain">
                        </div>
                        <button type="submit"
                                class="w-full h-11 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md">
                            {{ $order->payment_proof_url ? 'Unggah Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @else
            <div class="bg-white rounded-2xl p-6 text-center text-xs text-slate-500">
                Belum ada pesanan aktif. <a href="{{ route('catalog') }}" class="text-[#f26b45] font-bold underline">Mulai Belanja</a>
            </div>
        @endif

    </div>

    @section('bottom-bar')
        <div class="sticky bottom-0 z-40 bg-white/95 backdrop-blur-md px-4 py-3 shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100 w-full flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex-1 h-11 border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center justify-center">
                Ke Beranda
            </a>
            <a href="{{ route('order.tracking', ['id' => $order?->order_number ?? 'CPT-2026-001']) }}" class="flex-1 h-11 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl flex items-center justify-center shadow-md">
                Lacak Status Pesanan
            </a>
        </div>
    @endsection

</x-layouts.app>
