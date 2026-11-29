<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Design;
use App\Models\User;
use Illuminate\Support\Str;

class CustomerSessionService
{
    public function activeUser(): ?User
    {
        if (auth()->check()) {
            return auth()->user();
        }

        return User::where('email', 'budi@ciptaloka.com')->first()
            ?? User::where('role', 'customer')->first()
            ?? User::first();
    }

    public function activeCart(bool $createIfMissing = false): ?Cart
    {
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
            $guestToken = session('cart_token');
            if ($guestToken) {
                $guestCart = Cart::where('session_token', $guestToken)->first();
                if ($guestCart && $guestCart->id !== $cart?->id) {
                    if (! $cart) {
                        $guestCart->update(['user_id' => auth()->id()]);
                        $cart = $guestCart;
                    } else {
                        $guestCart->items()->update(['cart_id' => $cart->id]);
                        $guestCart->delete();
                    }
                }
            }
            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => auth()->id()]);
            }
            return $cart;
        }

        $token = session('cart_token');
        if (! $token && $createIfMissing) {
            $token = (string) Str::uuid();
            session(['cart_token' => $token]);
        }

        if (! $token) {
            return null;
        }

        return $createIfMissing
            ? Cart::firstOrCreate(['session_token' => $token])
            : Cart::where('session_token', $token)->first();
    }

    public function summarizeCart(?Cart $cart, ?User $user = null): array
    {
        $user ??= $this->activeUser();
        $items = $cart ? $cart->items()->with(['product', 'design'])->get() : collect();

        $subtotal = 0;
        $totalQty = 0;

        if ($items->isNotEmpty()) {
            foreach ($items as $ci) {
                $unit = (int) ($ci->product_snapshot['unit_price'] ?? $ci->product?->base_price ?? 59000);
                $subtotal += $unit * $ci->quantity;
                $totalQty += $ci->quantity;
            }
        } else {
            $fallbackDesign = session('latest_design_id')
                ? Design::with('product')->find(session('latest_design_id'))
                : Design::with('product')->latest('id')->first();
            $subtotal = (int) ($fallbackDesign?->product?->base_price ?? 59000);
            $totalQty = 1;
        }

        $shippingCost = (int) ($cart?->shipping_cost ?? 15000);
        $insuranceFee = (int) ($cart?->insurance_fee ?? 1000);
        $couponDiscount = (int) ($cart?->coupon_discount ?? 0);

        $availablePoints = (int) ($user?->loyalty_points ?? 0);
        $requestedPoints = (int) ($cart?->points_redeemed ?? 0);
        $usablePoints = min($requestedPoints, $availablePoints);
        $pointsDiscount = min($usablePoints * 10, max(0, $subtotal + $shippingCost + $insuranceFee - $couponDiscount));

        $grossTotal = $subtotal + $shippingCost + $insuranceFee;
        $netTotal = max(0, $grossTotal - $couponDiscount - $pointsDiscount);

        return [
            'items' => $items,
            'total_qty' => $totalQty,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'insurance_fee' => $insuranceFee,
            'coupon_code' => $cart?->coupon_code,
            'coupon_discount' => $couponDiscount,
            'points_redeemed' => $usablePoints,
            'points_discount' => $pointsDiscount,
            'gross_total' => $grossTotal,
            'total_amount' => $netTotal,
        ];
    }
}
