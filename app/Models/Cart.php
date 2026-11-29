<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_token',
        'address_id',
        'courier',
        'courier_service',
        'shipping_cost',
        'insurance_fee',
        'delivery_note',
        'payment_method',
        'points_redeemed',
        'coupon_code',
        'coupon_discount',
    ];

    protected $casts = [
        'shipping_cost' => 'integer',
        'insurance_fee' => 'integer',
        'points_redeemed' => 'integer',
        'coupon_discount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class)->latest();
    }
}
