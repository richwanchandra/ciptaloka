<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Models\Address;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Services\CustomerSessionService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private CustomerSessionService $customerSession,
        private StockService $stockService,
    ) {}

    public function address()
    {
        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart(true);
        $summary = $this->customerSession->summarizeCart($cart, $user);

        // Addresses tied to this user, or any address stored in this session cart
        if ($user) {
            $dbAddresses = Address::where('user_id', $user->id)
                ->orderByDesc('is_primary')
                ->latest()
                ->get();
        } else {
            // No user at all — show any address stored in the current cart (session)
            $dbAddresses = $cart && $cart->address_id
                ? Address::where('id', $cart->address_id)->get()
                : collect();
        }

        $selectedAddressId = $cart?->address_id ?: $dbAddresses->first()?->id;

        return view('pages.checkout-address', [
            'addresses'         => $dbAddresses,
            'selectedAddressId' => $selectedAddressId,
            'subtotal'          => $summary['subtotal'],
        ]);
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label'          => 'nullable|string|max:60',
            'recipient_name' => 'required|string|max:120',
            'phone'          => 'required|string|max:35',
            'full_address'   => 'required|string|max:500',
            'city'           => 'required|string|max:120',
            'postal_code'    => 'required|string|max:20',
            'is_primary'     => 'nullable|in:0,1',
        ]);

        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart(true);

        // Determine whether this will be the primary address
        $existingCount = $user ? Address::where('user_id', $user->id)->count() : 0;
        $makePrimary   = $request->input('is_primary') === '1' || $existingCount === 0;

        // Reset any existing primary if this one is being set as primary
        if ($makePrimary && $user) {
            Address::where('user_id', $user->id)->update(['is_primary' => false]);
        }

        $address = Address::create([
            'user_id'        => $user?->id,
            'label'          => trim($data['label'] ?? '') ?: 'Rumah',
            'recipient_name' => $data['recipient_name'],
            'phone'          => $data['phone'],
            'full_address'   => $data['full_address'],
            'city'           => $data['city'],
            'postal_code'    => $data['postal_code'],
            'is_primary'     => $makePrimary,
        ]);

        // Auto-select the newly added address in the cart
        if ($cart) {
            $cart->update(['address_id' => $address->id]);
        }

        return redirect()
            ->route('checkout.address')
            ->with('success', 'Alamat "' . $address->recipient_name . '" berhasil disimpan!');
    }

    public function selectAddress(Request $request)
    {
        $data = $request->validate([
            'address_id' => 'required|integer|exists:addresses,id',
        ]);

        $cart = $this->customerSession->activeCart(true);
        $cart->update(['address_id' => $data['address_id']]);

        return redirect()->route('checkout.shipping');
    }

    public function shipping()
    {
        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart(true);
        $summary = $this->customerSession->summarizeCart($cart, $user);

        $shippingOptions = [
            [
                'courier' => 'JNE',
                'service' => 'JNE Reguler',
                'etd' => '1 - 2 Hari Kerja',
                'price' => 'Rp15.000',
                'raw_price' => 15000,
                'badge' => 'Rekomendasi',
            ],
            [
                'courier' => 'SiCepat',
                'service' => 'SiCepat BEST (Next Day)',
                'etd' => 'Besok Sampai',
                'price' => 'Rp22.000',
                'raw_price' => 22000,
                'badge' => 'Kilat',
            ],
            [
                'courier' => 'J&T',
                'service' => 'J&T Express EZ',
                'etd' => '2 - 3 Hari Kerja',
                'price' => 'Rp16.000',
                'raw_price' => 16000,
                'badge' => '',
            ],
        ];

        $selectedAddress = $cart->address ?? ($user?->addresses()->first());

        return view('pages.checkout-shipping', [
            'shippingOptions' => $shippingOptions,
            'cart' => $cart,
            'summary' => $summary,
            'selectedAddress' => $selectedAddress,
        ]);
    }

    public function selectShipping(Request $request)
    {
        $data = $request->validate([
            'courier' => 'required|in:JNE,SiCepat,J&T',
            'insurance_included' => 'boolean',
            'delivery_note' => 'nullable|string|max:300',
        ]);

        $map = [
            'JNE' => ['JNE Reguler (1-2 hari)', 15000],
            'SiCepat' => ['SiCepat BEST (Next Day)', 22000],
            'J&T' => ['J&T Express EZ (2-3 hari)', 16000],
        ];
        [$service, $cost] = $map[$data['courier']];

        $cart = $this->customerSession->activeCart(true);
        $cart->update([
            'courier' => $data['courier'],
            'courier_service' => $service,
            'shipping_cost' => $cost,
            'insurance_fee' => $request->boolean('insurance_included', true) ? 1000 : 0,
            'delivery_note' => $data['delivery_note'] ?? null,
        ]);

        return redirect()->route('checkout.payment');
    }

    public function payment()
    {
        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart(true);
        $summary = $this->customerSession->summarizeCart($cart, $user);

        return view('pages.checkout-payment', [
            'user' => $user,
            'cart' => $cart,
            'summary' => $summary,
            'availablePoints' => (int) ($user?->loyalty_points ?? 0),
        ]);
    }

    public function selectPayment(Request $request)
    {
        $data = $request->validate([
            'payment_method' => 'required|string|max:40',
            'use_points' => 'boolean',
        ]);

        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart(true);

        $availablePoints = (int) ($user?->loyalty_points ?? 0);
        $pointsToUse = $request->boolean('use_points') ? min(2000, $availablePoints) : 0;

        $cart->update([
            'payment_method' => $data['payment_method'],
            'points_redeemed' => $pointsToUse,
        ]);

        return redirect()->route('checkout.summary');
    }

    public function summary()
    {
        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart();
        $summary = $this->customerSession->summarizeCart($cart, $user);
        $cartItems = $summary['items'];

        $fallbackDesign = $cartItems->isEmpty()
            ? (session('latest_design_id') ? Design::with(['product', 'deviceModel'])->find(session('latest_design_id')) : Design::with(['product', 'deviceModel'])->latest('id')->first())
            : null;

        $address = $cart?->address ?? ($user?->addresses()->orderByDesc('is_primary')->first());

        $stockStates = $cart ? $this->stockService->cartIssues($cart) : [];
        $stockBlocked = collect($stockStates)->contains(fn (array $state) => (bool) ($state['has_issue'] ?? false));

        return view('pages.checkout-summary', [
            'cart' => $cart,
            'cartItems' => $cartItems,
            'fallbackDesign' => $fallbackDesign,
            'address' => $address,
            'user' => $user,
            'subtotal' => $summary['subtotal'],
            'shippingCost' => $summary['shipping_cost'],
            'insuranceFee' => $summary['insurance_fee'],
            'couponDiscount' => $summary['coupon_discount'],
            'pointsDiscount' => $summary['points_discount'],
            'totalAmount' => $summary['total_amount'],
            'stockStates' => $stockStates,
            'stockBlocked' => $stockBlocked,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $user = $this->customerSession->activeUser();
        $cart = $this->customerSession->activeCart();
        $summary = $this->customerSession->summarizeCart($cart, $user);
        $cartItems = $summary['items'];

        $address = $cart?->address ?? ($user?->addresses()->orderByDesc('is_primary')->first());

        try {
            $order = DB::transaction(function () use ($cart, $cartItems, $user, $address, $summary) {
                $method = $cart?->payment_method ?? 'bca_va';
                $vaPrefixes = [
                    'bca_va' => '8849',
                    'mandiri_va' => '8901',
                    'bni_va' => '8812',
                    'bri_va' => '8880',
                ];
                $prefix = $vaPrefixes[$method] ?? '8849';
                $vaNumber = $prefix . ' ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999);

                $order = Order::create([
                    'order_number' => 'CPT-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
                    'user_id' => $user?->id,
                    'address_id' => $address?->id,
                    'shipping_recipient_name' => $address?->recipient_name ?? $user?->name ?? 'Pelanggan Ciptaloka',
                    'shipping_phone' => $address?->phone ?? $user?->phone ?? '-',
                    'shipping_full_address' => $address?->full_address ?? 'Alamat belum dilengkapi',
                    'shipping_city' => $address?->city ?? '-',
                    'shipping_postal_code' => $address?->postal_code ?? '-',
                    'status' => 'pending_payment',
                    'payment_status' => 'pending',
                    'payment_method' => $method,
                    'va_number' => $vaNumber,
                    'va_expired_at' => now()->addDay(),
                    'subtotal' => $summary['subtotal'],
                    'shipping_cost' => $summary['shipping_cost'],
                    'insurance_fee' => $summary['insurance_fee'],
                    'points_redeemed' => $summary['points_redeemed'],
                    'points_discount' => $summary['points_discount'] + $summary['coupon_discount'],
                    'total_amount' => $summary['total_amount'],
                    'courier' => $cart?->courier ?? 'JNE',
                    'courier_service' => $cart?->courier_service ?? 'JNE Reguler (1-2 hari)',
                    'estimated_delivery' => now()->addDays(2)->format('d M Y') . ' - ' . now()->addDays(4)->format('d M Y'),
                    'notes' => $cart?->delivery_note,
                ]);

                if ($cartItems->isNotEmpty()) {
                    foreach ($cartItems as $ci) {
                        $prodSnap = $ci->product_snapshot ?? [];
                        $unitPrice = (int) ($prodSnap['unit_price'] ?? $ci->product?->base_price ?? 59000);
                        $variantDesc = trim(implode(' · ', array_filter([
                            $prodSnap['color_name'] ?? null,
                            $prodSnap['size'] ?? null,
                            ! empty($prodSnap['device_model']) ? trim(($prodSnap['device_brand'] ?? '') . ' ' . $prodSnap['device_model']) : null,
                        ])));

                        $variantId = $ci->product_variant_id;
                        if (! $variantId && $ci->product) {
                            $variantId = $this->stockService->resolveVariantFromSnapshot($ci->product, $prodSnap)?->id;
                        }

                        $deviceId = $ci->device_model_id;
                        if (! $deviceId) {
                            $deviceId = $this->stockService->resolveDeviceFromSnapshot($prodSnap)?->id;
                        }

                        $order->items()->create([
                            'product_id' => $ci->product_id,
                            'product_variant_id' => $variantId,
                            'device_model_id' => $deviceId,
                            'design_id' => $ci->design_id,
                            'product_snapshot' => $prodSnap,
                            'design_snapshot' => $ci->design_snapshot,
                            'product_name' => $prodSnap['name'] ?? ($ci->product?->name ?? 'Produk Custom'),
                            'variant_description' => $variantDesc ?: 'Custom Studio',
                            'print_side' => $prodSnap['side_label'] ?? 'Depan',
                            'price' => $unitPrice,
                            'quantity' => $ci->quantity,
                            'subtotal' => $unitPrice * $ci->quantity,
                            'image_url' => $ci->preview_url ?? ($ci->design?->preview_image_url ?? $ci->product?->image_url),
                            'raw_file_path' => $ci->raw_file_path,
                            'preview_image_path' => $ci->preview_image_path,
                            'customization_notes' => $ci->customization_notes,
                        ]);
                    }
                    $cart->items()->delete();
                    $cart->update(['coupon_code' => null, 'coupon_discount' => 0, 'points_redeemed' => 0]);
                } else {
                    $latestDesign = session('latest_design_id')
                        ? Design::with(['product', 'deviceModel'])->find(session('latest_design_id'))
                        : Design::with(['product', 'deviceModel'])->latest('id')->first();
                    $meta = $latestDesign?->metadata ?? [];

                    $fallbackVariantId = $meta['product_variant_id'] ?? null;
                    if (! $fallbackVariantId && $latestDesign?->product) {
                        $fallbackVariantId = $latestDesign->product->variants()->orderBy('id')->value('id');
                    }

                    $order->items()->create([
                        'product_id' => $latestDesign?->product_id,
                        'product_variant_id' => $fallbackVariantId,
                        'device_model_id' => $latestDesign?->device_model_id,
                        'design_id' => $latestDesign?->id,
                        'product_snapshot' => [
                            'name' => $latestDesign?->product?->name ?? 'Produk Custom Ciptaloka',
                            'color_name' => $meta['product_color_name'] ?? 'Putih',
                            'size' => $meta['product_size'] ?? null,
                            'device_brand' => $meta['device_brand'] ?? null,
                            'device_model' => $meta['device_model'] ?? null,
                        ],
                        'design_snapshot' => $meta,
                        'product_name' => $latestDesign?->product?->name ?? 'Produk Custom Ciptaloka',
                        'variant_description' => trim(($meta['product_color_name'] ?? 'Putih') . ' · ' . ($meta['device_model'] ?? $meta['product_size'] ?? '')),
                        'print_side' => $latestDesign?->side ?? 'depan',
                        'price' => $summary['subtotal'],
                        'quantity' => 1,
                        'subtotal' => $summary['subtotal'],
                        'image_url' => $latestDesign?->preview_image_url,
                        'raw_file_path' => $latestDesign?->raw_file_path,
                        'preview_image_path' => $latestDesign?->preview_file_path,
                        'customization_notes' => $meta['customization_notes'] ?? null,
                    ]);
                }

                if ($user && $summary['points_redeemed'] > 0) {
                    $user->decrement('loyalty_points', min($user->loyalty_points, $summary['points_redeemed']));
                }

                OrderStatusLog::create([
                    'order_id' => $order->id,
                    'stage_title' => 'Pesanan Berhasil Dibuat',
                    'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
                    'stage_description' => 'Menunggu pembayaran & unggah bukti transfer oleh pelanggan sebelum verifikasi Admin.',
                    'is_completed' => true,
                    'is_current' => true,
                    'sort_order' => 1,
                ]);

                // Potong stok di dalam transaksi yang sama: lockForUpdate + rollback total bila gagal.
                $this->stockService->deductForOrder($order, $user?->id);

                return $order;
            });
        } catch (InsufficientStockException $e) {
            return redirect()->route('cart.index')
                ->with('error', $e->getMessage())
                ->withErrors(['stock' => $e->getMessage()]);
        }

        session(['latest_order_number' => $order->order_number]);

        return redirect()->route('payment.pending', ['order' => $order->order_number])
            ->with('success', "Pesanan #{$order->order_number} berhasil dibuat! Silakan unggah bukti pembayaran.");
    }
}
