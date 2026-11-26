<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $categoryId = $this->route('category');
        $categoryId = is_object($categoryId) ? $categoryId->id : $categoryId;

        return [
            'name'       => 'required|string|max:255|unique:categories,name,' . $categoryId,
            'slug'       => 'required|string|max:255|unique:categories,slug,' . $categoryId,
            'subtitle'   => 'nullable|string|max:255',
            'image_url'  => 'nullable|url|max:500',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ];
    }
}
