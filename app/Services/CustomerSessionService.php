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

        // Prototype fallback: use the demo customer so addresses always have a user_id
        return User::where('email', 'budi@ciptaloka.com')->first()
            ?? User::where('role', 'customer')->orderBy('id')->first()
            ?? User::orderBy('id')->first();
    }

    public function activeCart(bool $createIfMissing = false): ?Cart
    {
        // Real authenticated user
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->latest('id')->first();

            // Merge any pending guest cart into the user cart
            $guestToken = session('cart_token');
            if ($guestToken) {
                $guestCart = Cart::where('session_token', $guestToken)->first();
                if ($guestCart && $guestCart->id !== $cart?->id) {
                    if (! $cart) {
                        $guestCart->update(['user_id' => auth()->id(), 'session_token' => null]);
                        $cart = $guestCart;
                    } else {
                        $guestCart->items()->update(['cart_id' => $cart->id]);
                        $guestCart->delete();
                    }
                    session()->forget('cart_token');
                }
            }

            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => auth()->id()]);
            }
            return $cart;
        }

        // Prototype fallback: when no real auth, use the prototype user's DB cart
        // so that addresses (which are stored per user_id) stay consistent.
        $protoUser = $this->activeUser();
        if ($protoUser) {
            $cart = Cart::where('user_id', $protoUser->id)->latest('id')->first();
            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => $protoUser->id]);
            }
            return $cart;
        }

        // Pure guest fallback (no user in DB at all)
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
