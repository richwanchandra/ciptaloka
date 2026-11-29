<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Services\CustomerSessionService;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function __construct(private CustomerSessionService $customerSession) {}

    /**
     * Store a new review for a product.
     */
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:2000',
            'guest_name' => 'nullable|string|max:100',
        ]);

        $user = $this->customerSession->activeUser();

        ProductReview::create([
            'product_id' => $product->id,
            'user_id'    => $user?->id,
            'guest_name' => $user ? null : ($data['guest_name'] ?? null),
            'rating'     => (int) $data['rating'],
            'comment'    => $data['comment'] ?? null,
        ]);

        // Recalculate aggregate rating on the product
        $avg = ProductReview::where('product_id', $product->id)
            ->where('is_approved', true)
            ->avg('rating');

        $count = ProductReview::where('product_id', $product->id)
            ->where('is_approved', true)
            ->count();

        $product->update([
            'rating'        => round($avg, 1),
            'reviews_count' => $count,
        ]);

        return redirect()
            ->route('products.show', $slug)
            ->with('review_success', 'Ulasan Anda berhasil dikirim! Terima kasih atas penilaiannya.');
    }
}
