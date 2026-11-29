<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductQuestion;
use App\Services\CustomerSessionService;
use Illuminate\Http\Request;

class ProductQuestionController extends Controller
{
    public function __construct(private CustomerSessionService $customerSession) {}

    /**
     * Store a new question for a product.
     */
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'question'   => 'required|string|min:10|max:1000',
            'guest_name' => 'nullable|string|max:100',
        ]);

        $user = $this->customerSession->activeUser();

        ProductQuestion::create([
            'product_id' => $product->id,
            'user_id'    => $user?->id,
            'guest_name' => $user ? null : ($data['guest_name'] ?? null),
            'question'   => $data['question'],
        ]);

        return redirect()
            ->route('products.show', $slug)
            ->with('question_success', 'Pertanyaan Anda berhasil dikirim! Tim kami akan menjawab segera.');
    }
}
