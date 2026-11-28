<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Design;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display 05 Keranjang & Checkout - membaca item & snapshot desain terbaru dari DB.
     */
    public function index(Request $request)
    {
        $cart = $this->findActiveCart();

        // Jika datang dari ?design=ID dan belum ada di cart_items, tampilkan desain tersebut
        $requestedDesignId = $request->integer('design');
        if ($requestedDesignId) {
            session(['latest_design_id' => $requestedDesignId]);
        }

        $cartItems = [];
        if ($cart && $cart->items()->exists()) {
            $items = $cart->items()->with(['product', 'design.deviceModel'])->get();
            foreach ($items as $ci) {
                $prodSnap = $ci->product_snapshot ?? [];
                $desSnap = $ci->design_snapshot ?? [];
                $product = $ci->product;
                $rawPrice = (int) ($prodSnap['unit_price'] ?? $product?->base_price ?? 59000);
                $previewType = $prodSnap['mockup_type'] ?? ($product?->mockup_type ?? 'shirt');
                $colorName = $prodSnap['color_name'] ?? 'Putih';
                $sizeName = $prodSnap['size'] ?? null;

                $variantParts = ["Warna: {$colorName}"];
                if ($sizeName && in_array($previewType, ['shirt', 'hoodie'], true)) {
                    $variantParts[] = "Ukuran: {$sizeName}";
                }
                if (! empty($prodSnap['device_model'])) {
                    $variantParts[] = trim(($prodSnap['device_brand'] ?? '') . ' ' . $prodSnap['device_model']);
                }

                $uploadedImg = $desSnap['uploaded_image_url'] ?? $ci->design?->metadata['uploaded_image_url'] ?? null;
                $canvasPreview = $ci->preview_url;
                $assetImg = $desSnap['studio_asset']['file_url'] ?? $ci->design?->metadata['studio_asset']['file_url'] ?? null;

                $cartItems[] = [
                    'id' => $ci->id,
                    'design_id' => $ci->design_id,
                    'name' => $prodSnap['name'] ?? $product?->name ?? 'Produk Custom',
                    'variant' => implode(' • ', $variantParts),
                    'print_side' => 'Cetak ' . ($prodSnap['side_label'] ?? $product?->print_area_spec ?? 'Depan'),
                    'price' => 'Rp' . number_format($rawPrice, 0, ',', '.'),
                    'raw_price' => $rawPrice,
                    'qty' => (int) $ci->quantity,
                    'image' => $canvasPreview ?: ($uploadedImg ?: ($product?->image_url ?? '')),
                    'canvas_preview' => $canvasPreview,
                    'uploaded_image' => $uploadedImg,
                    'studio_asset_url' => $assetImg,
                    'custom_text' => $desSnap['custom_text'] ?? $ci->design?->custom_text,
                    'text_color' => $desSnap['text_color'] ?? '#F26B45',
                    'clipart' => $desSnap['clipart'] ?? null,
                    'rotation' => (int) ($desSnap['rotation'] ?? 0),
                    'scale' => (float) ($desSnap['scale'] ?? 1),
                    'color_hex' => $prodSnap['color_hex'] ?? '#FFFFFF',
                    'preview_type' => $previewType,
                    'customization_notes' => $ci->customization_notes,
                    'is_db_item' => true,
                    'edit_url' => $product ? route('studio', array_filter([
                        'product' => $product->slug,
                        'color' => $colorName,
                        'size' => $sizeName,
                    ])) : route('catalog'),
                ];
            }
        }

        if ($cartItems === []) {
            $design = null;
            if ($requestedDesignId) {
                $design = Design::with(['product', 'deviceModel'])->find($requestedDesignId);
            }
            if (! $design && session('latest_design_id')) {
                $design = Design::with(['product', 'deviceModel'])->find(session('latest_design_id'));
            }
            if (! $design) {
                $design = Design::with(['product', 'deviceModel'])->latest('id')->first();
            }

            if ($design && $design->product) {
                $product = $design->product;
                $meta = $design->metadata ?? [];
                $colorName = $meta['product_color_name'] ?? 'Putih';
                $colorHex = $meta['product_color_hex'] ?? '#FFFFFF';
                $sizeName = $meta['product_size'] ?? null;
                $uploadedImage = $meta['uploaded_image_url'] ?? $design->preview_image_url;
                $rawPrice = (int) $product->base_price;
                $previewType = $product->mockup_type ?: match ($product->slug) {
                    'mug-keramik' => 'mug',
                    'tote-bag-canvas' => 'tote',
                    'hoodie-jumper' => 'hoodie',
                    'casing-armor' => 'phone-case',
                    'tumbler-vacuum' => 'tumbler',
                    default => 'shirt',
                };

                $variantText = 'Warna: ' . $colorName;
                if ($sizeName && in_array($previewType, ['shirt', 'hoodie'], true)) {
                    $variantText .= ' • Ukuran: ' . $sizeName;
                }
                if (! empty($meta['device_model'])) {
                    $variantText .= ' • ' . trim(($meta['device_brand'] ?? '') . ' ' . $meta['device_model']);
                }

                $cartItems[] = [
                    'id' => $design->id,
                    'design_id' => $design->id,
                    'name' => $product->name,
                    'variant' => $variantText,
                    'print_side' => 'Cetak ' . ucfirst($design->side ?? 'depan') . ' (' . $product->print_area_spec . ')',
                    'price' => 'Rp' . number_format($rawPrice, 0, ',', '.'),
                    'raw_price' => $rawPrice,
                    'qty' => 1,
                    'image' => $meta['canvas_preview_url'] ?? ($uploadedImage ?: $product->image_url),
                    'canvas_preview' => $meta['canvas_preview_url'] ?? null,
                    'uploaded_image' => $uploadedImage,
                    'studio_asset_url' => $meta['studio_asset']['file_url'] ?? null,
                    'custom_text' => $design->custom_text,
                    'text_color' => $design->text_color ?? '#F26B45',
                    'clipart' => $meta['clipart'] ?? null,
                    'rotation' => $design->rotation ?? 0,
                    'scale' => $design->scale ?? 1,
                    'color_hex' => $colorHex,
                    'preview_type' => $previewType,
                    'customization_notes' => $meta['customization_notes'] ?? null,
                    'is_db_item' => false,
                    'edit_url' => route('studio', array_filter([
                        'product' => $product->slug,
                        'color' => $colorName,
                        'size' => $sizeName,
                    ])),
                ];
            } else {
                $fallbackProduct = Product::active()->first();
                $rawPrice = (int) ($fallbackProduct?->base_price ?? 59000);
                $cartItems[] = [
                    'id' => 1,
                    'design_id' => null,
                    'name' => $fallbackProduct?->name ?? 'Kaos O-Neck RedMango Custom',
                    'variant' => 'Warna: Putih • Ukuran: L',
                    'print_side' => 'Cetak Depan A3 (DTF Full Color)',
                    'price' => 'Rp' . number_format($rawPrice, 0, ',', '.'),
                    'raw_price' => $rawPrice,
                    'qty' => 1,
                    'image' => $fallbackProduct?->image_url ?? '',
                    'canvas_preview' => null,
                    'uploaded_image' => null,
                    'studio_asset_url' => null,
                    'custom_text' => null,
                    'text_color' => '#F26B45',
                    'clipart' => null,
                    'rotation' => 0,
                    'scale' => 1,
                    'color_hex' => '#FFFFFF',
                    'preview_type' => 'shirt',
                    'customization_notes' => null,
                    'is_db_item' => false,
                    'edit_url' => route('studio'),
                ];
            }
        }

        return view('pages.cart', compact('cartItems'));
    }

    public function updateQty(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:500']);
        $cartItem->update(['quantity' => $request->integer('quantity')]);
        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function destroyItem(CartItem $cartItem)
    {
        $cart = $cartItem->cart;
        $cartItem->delete();

        if ($cart && $cart->items()->count() === 0) {
            return redirect()->route('cart.empty');
        }
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function empty()
    {
        return view('pages.cart-empty');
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
