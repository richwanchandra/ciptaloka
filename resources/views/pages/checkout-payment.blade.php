<x-layouts.app title="Metode Pembayaran & Tukar Poin">

    <x-navbar variant="subpage"
              title="Metode Pembayaran"
              :backUrl="route('checkout.shipping')"
              :helpUrl="route('support.contact')" />

    @php
        $maxUsablePoints = min(2000, $availablePoints);
        $maxPointsRp = $maxUsablePoints * 10;
    @endphp

    <form id="checkout-payment-form" method="POST" action="{{ route('checkout.payment.select') }}"
          class="px-4 py-3 flex-1 pb-24 md:pb-8"
          x-data="{
              selectedPayment: {{ Js::from($cart->payment_method ?? 'bca_va') }},
              usePoints: {{ ($cart->points_redeemed ?? 0) > 0 || $maxUsablePoints > 0 ? 'true' : 'false' }},
              vaAccordionOpen: true,
              subtotal: {{ $summary['subtotal'] ?? 59000 }},
              shippingCost: {{ $summary['shipping_cost'] ?? 15000 }},
              insurance: {{ $summary['insurance_fee'] ?? 1000 }},
              couponDiscount: {{ $summary['coupon_discount'] ?? 0 }},
              maxPointsRp: {{ $maxPointsRp }},
              get pointsDiscountAmount() { return this.usePoints ? Math.min(this.maxPointsRp, Math.max(0, this.subtotal + this.shippingCost + this.insurance - this.couponDiscount)) : 0; },
              get totalBill() { return Math.max(0, (this.subtotal + this.shippingCost + this.insurance - this.couponDiscount) - this.pointsDiscountAmount); },
              formatRupiah(num) { return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); },
              init() {
                  this.$nextTick(() => { const el = document.getElementById('payment-dock-total'); if (el) el.textContent = this.formatRupiah(this.totalBill); });
                  this.$watch('totalBill', v => { const el = document.getElementById('payment-dock-total'); if (el) el.textContent = this.formatRupiah(v); });
              }
          }">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6 items-start">
            <div class="md:col-span-7 flex flex-col gap-3.5">
                <x-stepper :step="4" />

                {{-- Loyalty Points Redemption --}}
                <div class="relative overflow-hidden rounded-2xl p-4 shadow-sm border border-orange-100"
                     style="background: linear-gradient(148.66deg, rgb(255, 219, 209) 0%, rgb(255, 255, 255) 55%, rgb(243, 244, 245) 100%);">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-[#191c1d]">Poin Cipta Anda</h2>
                            <p class="text-xs text-[#58413b]">
                                Tersedia <strong>{{ number_format($availablePoints, 0, ',', '.') }} Poin</strong>
                                (Setara Rp{{ number_format($availablePoints * 10, 0, ',', '.') }})
                            </p>
                        </div>
                        @if($maxUsablePoints > 0)
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-2 rounded-xl border border-slate-100 shadow-xs">
                            <input type="hidden" name="use_points" value="0">
                            <input type="checkbox" name="use_points" value="1" x-model="usePoints" class="w-4 h-4 accent-[#f26b45]">
                            <span class="text-xs font-bold text-[#191c1d]">Tukar {{ number_format($maxUsablePoints, 0, ',', '.') }} Poin (−Rp{{ number_format($maxPointsRp, 0, ',', '.') }})</span>
                        </label>
                        @endif
                    </div>
                </div>

                {{-- Voucher / Coupon --}}
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2">
                    <span class="text-xs font-bold text-[#191c1d]">Punya Kode Voucher?</span>
                    @if($cart->coupon_code ?? false)
                        <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2 text-xs">
                            <span class="font-bold text-emerald-700">✓ {{ $cart->coupon_code }} (−Rp{{ number_format($summary['coupon_discount'] ?? 0, 0, ',', '.') }})</span>
                            <a href="{{ route('cart.coupon.remove') }}" class="text-red-500 font-semibold hover:underline">Hapus</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Contoh: CIPTAHEMAT" required
                                   class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-200 focus:border-[#f26b45] outline-none uppercase">
                            <button type="submit" class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800">Pakai</button>
                        </form>
                    @endif
                </div>

                {{-- Payment Methods --}}
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5">
                    <h3 class="text-sm font-bold text-[#191c1d]">Pilih Metode Pembayaran</h3>
                    @foreach ([
                        'bca_va' => ['BCA Virtual Account', 'Transfer bank BCA (upload bukti transfer)'],
                        'mandiri_va' => ['Mandiri Virtual Account', 'Transfer bank Mandiri (upload bukti transfer)'],
                        'bni_va' => ['BNI Virtual Account', 'Transfer bank BNI (upload bukti transfer)'],
                        'bri_va' => ['BRI Virtual Account', 'Transfer bank BRI (upload bukti transfer)'],
                        'qris' => ['QRIS (All E-Wallet & M-Banking)', 'Scan QRIS instan & unggah bukti'],
                        'gopay' => ['GoPay / E-Wallet', 'Transfer GoPay/OVO/ShopeePay'],
                    ] as $code => [$label, $desc])
                        <label class="p-3 rounded-xl border-2 cursor-pointer flex items-center justify-between transition-all"
                               :class="selectedPayment === '{{ $code }}' ? 'border-[#f26b45] bg-[#fff6f3]' : 'border-slate-100 hover:border-slate-200'">
                            <div>
                                <span class="text-xs font-bold text-[#191c1d] block">{{ $label }}</span>
                                <span class="text-[11px] text-[#58413b]">{{ $desc }}</span>
                            </div>
                            <input type="radio" name="payment_method" value="{{ $code }}" x-model="selectedPayment" class="w-4 h-4 accent-[#f26b45]">
                        </label>
                    @endforeach
                </div>

                <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-3.5 text-xs text-blue-950">
                    <strong>Alur Verifikasi Pesanan:</strong> Setelah membuat pesanan, Anda akan diminta mengunggah <strong>foto bukti transfer</strong> agar Admin memverifikasi sebelum pakaian diproduksi &amp; dikirim.
                </div>
            </div>

            <div class="md:col-span-5 flex flex-col gap-3.5 md:sticky md:top-4">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h4 class="text-sm font-bold text-[#191c1d]">Rincian Pembayaran</h4>
                        <span class="text-xs text-[#58413b]">{{ $summary['total_qty'] ?? 1 }} Barang</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#58413b]">Subtotal Produk</span>
                        <span class="font-medium text-[#191c1d]">Rp{{ number_format($summary['subtotal'] ?? 59000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#58413b]">Pengiriman ({{ $cart->courier ?? 'JNE' }})</span>
                        <span class="font-medium text-[#191c1d]">Rp{{ number_format($summary['shipping_cost'] ?? 15000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#58413b]">Asuransi Pengiriman</span>
                        <span class="font-medium text-[#191c1d]">Rp{{ number_format($summary['insurance_fee'] ?? 1000, 0, ',', '.') }}</span>
                    </div>
                    @if(($summary['coupon_discount'] ?? 0) > 0)
                    <div class="flex items-center justify-between text-xs text-emerald-700 font-semibold">
                        <span>Kupon ({{ $summary['coupon_code'] }})</span>
                        <span>-Rp{{ number_format($summary['coupon_discount'], 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div x-show="usePoints && pointsDiscountAmount > 0" class="bg-[#ecfdf5] rounded-xl px-3 py-2 flex items-center justify-between text-xs text-[#047857] font-bold">
                        <span>Potongan Poin Cipta</span>
                        <span x-text="'-' + formatRupiah(pointsDiscountAmount)"></span>
                    </div>

                    <hr class="border-slate-100 my-1">

                    <div class="flex items-center justify-between">
                        <div class="text-sm font-bold text-[#191c1d]">Total Tagihan</div>
                        <div class="text-xl font-black text-[#f26b45]" x-text="formatRupiah(totalBill)"></div>
                    </div>

                    <div class="hidden md:flex flex-col gap-2 mt-2 pt-2 border-t border-slate-100">
                        <button type="submit"
                                class="w-full h-11 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-sm rounded-xl shadow-md flex items-center justify-center gap-2 transition-all">
                            <span>Tinjau Ringkasan Pesanan →</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @section('bottom-bar')
        <div class="block md:hidden">
            <aside class="fixed inset-x-0 bottom-0 left-1/2 z-[80] w-full max-w-[420px] -translate-x-1/2 bg-white/95 backdrop-blur-md px-4 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] shadow-[0px_-4px_20px_0px_rgba(0,0,0,0.08)] border-t border-slate-100">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex flex-col">
                        <span class="text-xs text-[#58413b]">Total Bayar:</span>
                        <span id="payment-dock-total" class="text-xl font-extrabold text-[#191c1d] tracking-tight leading-tight">
                            Rp{{ number_format(($summary['subtotal'] ?? 59000) + ($summary['shipping_cost'] ?? 15000) + ($summary['insurance_fee'] ?? 1000) - ($summary['coupon_discount'] ?? 0), 0, ',', '.') }}
                        </span>
                    </div>
                    <button type="submit" form="checkout-payment-form"
                            class="h-[52px] px-6 bg-[#f26b45] hover:bg-[#e0552f] text-white font-bold text-base rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2">
                        <span>Tinjau Pesanan</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </aside>
        </div>
    @endsection

</x-layouts.app>
