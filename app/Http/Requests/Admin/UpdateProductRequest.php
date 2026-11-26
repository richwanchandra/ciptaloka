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
            'is_active'   => 'boolean',
        ];
    }
}
