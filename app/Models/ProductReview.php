<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'guest_name',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'rating'      => 'integer',
        'is_approved' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Display name for the reviewer.
     */
    public function getReviewerNameAttribute(): string
    {
        if ($this->user) {
            // Mask middle of the name for privacy, e.g. "Budi S."
            $parts = explode(' ', $this->user->name);
            if (count($parts) > 1) {
                return $parts[0] . ' ' . substr($parts[1], 0, 1) . '.';
            }
            return $this->user->name;
        }
        return $this->guest_name ?: 'Pembeli Terverifikasi';
    }
}
