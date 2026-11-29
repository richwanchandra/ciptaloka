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
        'shipping_recipient_name',
        'shipping_phone',
        'shipping_full_address',
        'shipping_city',
        'shipping_postal_code',
        'status',
        'payment_status',
        'payment_method',
        'va_number',
        'va_expired_at',
        'payment_proof_path',
        'payment_sender_bank',
        'payment_sender_name',
        'payment_transfer_amount',
        'payment_rejection_reason',
        'payment_verified_by',
        'payment_verified_at',
        'stock_deducted_at',
        'stock_restored_at',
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
        'payment_verified_at' => 'datetime',
        'stock_deducted_at' => 'datetime',
        'stock_restored_at' => 'datetime',
        'payment_transfer_amount' => 'integer',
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

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_verified_by');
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

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    /**
     * Stok sudah dipotong dan belum pernah dikembalikan.
     */
    public function canRestoreStock(): bool
    {
        return $this->stock_deducted_at !== null && $this->stock_restored_at === null;
    }

    public function isClosed(): bool
    {
        return in_array($this->status, ['cancelled', 'refunded'], true);
    }

    public function isAwaitingPayment(): bool
    {
        return $this->status === 'pending_payment'
            && in_array($this->payment_status, ['pending', 'rejected'], true);
    }

    public function isPaymentVerified(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! $this->payment_proof_path) {
            return null;
        }
        return '/storage/' . ltrim($this->payment_proof_path, '/');
    }

    public function getFormattedShippingAddressAttribute(): string
    {
        $parts = array_filter([
            $this->shipping_full_address ?? $this->address?->full_address,
            $this->shipping_city ?? $this->address?->city,
            $this->shipping_postal_code ?? $this->address?->postal_code,
        ]);
        return implode(', ', $parts);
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
