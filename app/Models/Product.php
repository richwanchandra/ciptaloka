<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $hidden = ['image_base64'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'min_order',
        'stock',
        'low_stock_threshold',
        'track_stock',
        'rating',
        'reviews_count',
        'image_url',
        'image_base64',
        'print_technique',
        'material',
        'etd_days',
        'print_area_spec',
        'is_featured',
        'is_customizable',
        'requires_device_model',
        'mockup_type',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'integer',
        'min_order' => 'integer',
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'track_stock' => 'boolean',
        'rating' => 'float',
        'reviews_count' => 'integer',
        'is_featured' => 'boolean',
        'is_customizable' => 'boolean',
        'requires_device_model' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function printSides(): HasMany
    {
        return $this->hasMany(ProductPrintSide::class);
    }

    public function deviceModels(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(DeviceModel::class, 'device_model_product');
    }

    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class)->latest();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    public function getImageSrcAttribute(): ?string
    {
        return $this->image_base64 ?: $this->image_url;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format($this->base_price, 0, ',', '.');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
