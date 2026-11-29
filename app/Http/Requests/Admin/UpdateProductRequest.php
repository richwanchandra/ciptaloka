<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $productId = $this->route('product');
        $productId = is_object($productId) ? $productId->id : $productId;

        return [
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:products,slug,' . $productId,
            'description' => 'nullable|string',
            'base_price'  => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image_url'   => 'nullable|url|max:500',
            'stock' => 'required|integer|min:0|max:1000000',
            'low_stock_threshold' => 'required|integer|min:0|max:1000000',
            'track_stock' => 'boolean',
            'is_active'   => 'boolean',
        ];
    }
}
