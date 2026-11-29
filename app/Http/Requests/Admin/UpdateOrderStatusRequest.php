<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                'pending_payment', 'pending', 'processing', 'in_production',
                'printing', 'quality_check', 'shipped', 'shipping',
                'delivered', 'cancelled', 'refunded',
            ])],
            'tracking_number' => 'nullable|string|max:120',
            'courier' => 'nullable|string|max:60',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
