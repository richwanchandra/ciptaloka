<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';
    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_RETURN = 'return';

    protected $fillable = [
        'product_id',
        'product_variant_id',
        'device_model_id',
        'order_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'reference_type',
        'reference_id',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'reference_id' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class)->withTrashed();
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_IN => 'Stok Masuk',
            self::TYPE_OUT => 'Stok Keluar',
            self::TYPE_RETURN => 'Pengembalian',
            self::TYPE_ADJUSTMENT => 'Penyesuaian',
            default => ucfirst((string) $this->type),
        };
    }

    public function getTargetLabelAttribute(): string
    {
        if ($this->device_model_id && $this->deviceModel) {
            return 'Casing ' . $this->deviceModel->label;
        }

        if ($this->product_variant_id && $this->variant) {
            return $this->variant->label;
        }

        return $this->product?->name ?? 'Produk dihapus';
    }

    public function getReferenceLabelAttribute(): string
    {
        if ($this->order_id && $this->order) {
            return 'Pesanan #' . $this->order->order_number;
        }

        return match ($this->reference_type) {
            'admin_adjustment' => 'Penyesuaian Admin',
            'stock_initial' => 'Stok Awal',
            default => $this->reference_type ? str_replace('_', ' ', $this->reference_type) : '—',
        };
    }

    public function scopeOfType($query, ?string $type)
    {
        return $type ? $query->where('type', $type) : $query;
    }
}
