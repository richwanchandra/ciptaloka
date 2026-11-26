<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255|unique:categories,name',
            'slug'       => 'required|string|max:255|unique:categories,slug',
            'subtitle'   => 'nullable|string|max:255',
            'image_url'  => 'nullable|url|max:500',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ];
    }
}
