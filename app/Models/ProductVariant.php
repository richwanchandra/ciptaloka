<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'color_name',
        'color_hex',
        'size',
        'sku',
        'stock',
        'low_stock_threshold',
        'mockup_image_path',
        'additional_price',
    ];

    protected $casts = [
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'additional_price' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    public function getLabelAttribute(): string
    {
        return trim($this->color_name . ' · ' . $this->size);
    }

    public function getMockupImageUrlAttribute(): ?string
    {
        if (! $this->mockup_image_path) {
            return null;
        }

        if (str_starts_with($this->mockup_image_path, 'http')) {
            return $this->mockup_image_path;
        }

        return asset(ltrim($this->mockup_image_path, '/'));
    }
}
