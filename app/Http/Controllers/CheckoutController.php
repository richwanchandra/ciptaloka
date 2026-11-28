<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function address()
    {
        $dbAddresses = Address::all();
        if ($dbAddresses->isNotEmpty()) {
            $addresses = $dbAddresses->map(fn ($addr) => [
                'id' => $addr->id,
                'is_primary' => $addr->is_primary,
                'name' => $addr->recipient_name,
                'phone' => $addr->phone,
                'address' => $addr->full_address . ', ' . $addr->city . ' ' . $addr->postal_code,
            ])->toArray();
        } else {
            $addresses = [
                [
                    'id' => 1,
                    'is_primary' => true,
                    'name' => 'Budi Santoso (Rumah Utama)',
                    'phone' => '+62 812-3456-7890',
                    'address' => 'Jl. Sukajadi No. 128, Pasteur, Kec. Sukajadi, Kota Bandung, Jawa Barat 40162',
                ],
            ];
        }

        return view('pages.checkout-address', compact('addresses'));
    }

    public function shipping()
    {
        $shippingOptions = [
            [
                'courier' => 'JNE',
                'service' => 'JNE Reguler',
                'etd' => '1 - 2 Hari Kerja',
                'price' => 'Rp15.000',
                'raw_price' => 15000,
                'selected' => true,
                'badge' => 'Rekomendasi',
            ],
            [
                'courier' => 'SiCepat',
                'service' => 'SiCepat BEST (Next Day)',
                'etd' => 'Besok Sampai',
                'price' => 'Rp22.000',
                'raw_price' => 22000,
                'selected' => false,
                'badge' => 'Kilat',
            ],
            [
                'courier' => 'J&T',
                'service' => 'J&T Express EZ',
                'etd' => '2 - 3 Hari Kerja',
                'price' => 'Rp16.000',
                'raw_price' => 16000,
                'selected' => false,
                'badge' => '',
            ],
        ];

        return view('pages.checkout-shipping', compact('shippingOptions'));
    }

    public function payment()
    {
        return view('pages.checkout-payment');
    }

    public function summary()
    {
        $cart = $this->findActiveCart();
        $cartItems = $cart ? $cart->items()->with(['product', 'design'])->get() : collect();
        $fallbackDesign = $cartItems->isEmpty()
            ? (session('latest_design_id') ? Design::with(['product', 'deviceModel'])->find(session('latest_design_id')) : Design::with(['product', 'deviceModel'])->latest('id')->first())
            : null;

        $subtotal = $cartItems->isNotEmpty()
            ? $cartItems->sum(fn ($ci) => (int) ($ci->product_snapshot['unit_price'] ?? $ci->product?->base_price ?? 59000) * $ci->quantity)
            : (int) ($fallbackDesign?->product?->base_price ?? 59000);
        $shippingCost = 15000;
        $insuranceFee = 1000;
        $pointsDiscount = 20000;
        $totalAmount = max(0, $subtotal + $shippingCost + $insuranceFee - $pointsDiscount);

        return view('pages.checkout-summary', compact(
            'cartItems', 'fallbackDesign', 'subtotal', 'shippingCost', 'insuranceFee', 'pointsDiscount', 'totalAmount'
        ));
    }

    /**
     * Buat pesanan nyata & salin snapshot desain dari `cart_items` ke `order_items`.
     */
    public function placeOrder(Request $request)
    {
        $cart = $this->findActiveCart();
        $cartItems = $cart ? $cart->items()->with(['product', 'design'])->get() : collect();

        $user = auth()->user() ?? User::where('email', 'budi@ciptaloka.com')->first() ?? User::first();
        $address = $user?->addresses()->first();

        $order = DB::transaction(function () use ($cart, $cartItems, $user, $address) {
            $subtotal = 0;
            $shippingCost = 15000;
            $insuranceFee = 1000;
            $pointsDiscount = 20000;

            if ($cartItems->isNotEmpty()) {
                foreach ($cartItems as $ci) {
                    $unitPrice = (int) ($ci->product_snapshot['unit_price'] ?? $ci->product?->base_price ?? 59000);
                    $subtotal += $unitPrice * $ci->quantity;
                }
            } else {
                $latestDesign = session('latest_design_id')
                    ? Design::with('product')->find(session('latest_design_id'))
                    : Design::with('product')->latest('id')->first();
                $subtotal = (int) ($latestDesign?->product?->base_price ?? 59000);
            }

            $totalAmount = max(0, $subtotal + $shippingCost + $insuranceFee - $pointsDiscount);

            $order = Order::create([
                'order_number' => 'CPT-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
                'user_id' => $user?->id,
                'address_id' => $address?->id,
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'payment_method' => 'bca_va',
                'va_number' => '8849 ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999),
                'va_expired_at' => now()->addDay(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'insurance_fee' => $insuranceFee,
                'points_redeemed' => 2000,
                'points_discount' => $pointsDiscount,
                'total_amount' => $totalAmount,
                'courier' => 'JNE',
                'courier_service' => 'Reguler (1-2 hari)',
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

                    $order->items()->create([
                        'product_id' => $ci->product_id,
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
            } else {
                $latestDesign = session('latest_design_id')
                    ? Design::with(['product', 'deviceModel'])->find(session('latest_design_id'))
                    : Design::with(['product', 'deviceModel'])->latest('id')->first();
                $meta = $latestDesign?->metadata ?? [];
                $order->items()->create([
                    'product_id' => $latestDesign?->product_id,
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
                    'price' => $subtotal,
                    'quantity' => 1,
                    'subtotal' => $subtotal,
                    'image_url' => $latestDesign?->preview_image_url,
                    'raw_file_path' => $latestDesign?->raw_file_path,
                    'preview_image_path' => $latestDesign?->preview_file_path,
                    'customization_notes' => $meta['customization_notes'] ?? null,
                ]);
            }

            OrderStatusLog::create([
                'order_id' => $order->id,
                'stage_title' => 'Pesanan Berhasil Dibuat',
                'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
                'stage_description' => 'Snapshot desain kustom tersimpan aman dan menunggu pembayaran.',
                'is_completed' => true,
                'is_current' => true,
                'sort_order' => 1,
            ]);

            return $order;
        });

        return redirect()->route('payment.pending', ['order' => $order->order_number]);
    }

    private function findActiveCart(): ?Cart
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->first();
        }
        $token = session('cart_token');
        return $token ? Cart::where('session_token', $token)->first() : null;
    }
}
