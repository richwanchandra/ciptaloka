<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'device_model_id',
        'design_id',
        'quantity',
        'product_snapshot',
        'design_snapshot',
        'raw_file_path',
        'preview_image_path',
        'customization_notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'product_snapshot' => 'array',
        'design_snapshot' => 'array',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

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
        return $this->belongsTo(DeviceModel::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function getPreviewUrlAttribute(): ?string
    {
        return $this->preview_image_path ? '/storage/' . ltrim($this->preview_image_path, '/') : null;
    }

    public function getRawFileUrlAttribute(): ?string
    {
        return $this->raw_file_path ? '/storage/' . ltrim($this->raw_file_path, '/') : null;
    }
}
