<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'address_id',
        'status',
        'payment_status',
        'payment_method',
        'va_number',
        'va_expired_at',
        'subtotal',
        'shipping_cost',
        'insurance_fee',
        'points_redeemed',
        'points_discount',
        'total_amount',
        'courier',
        'courier_service',
        'tracking_number',
        'estimated_delivery',
        'notes',
    ];

    protected $casts = [
        'va_expired_at' => 'datetime',
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'insurance_fee' => 'integer',
        'points_redeemed' => 'integer',
        'points_discount' => 'integer',
        'total_amount' => 'integer',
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
        return $this->hasMany(OrderItem::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('sort_order');
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getFormattedDiscountAttribute(): string
    {
        return '-Rp' . number_format($this->points_discount, 0, ',', '.');
    }
}
