<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeviceModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand',
        'model_name',
        'slug',
        'camera_mask_path',
        'print_area_override',
        'additional_price',
        'stock',
        'low_stock_threshold',
        'is_active',
    ];

    protected $casts = [
        'print_area_override' => 'array',
        'additional_price' => 'integer',
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active' => 'boolean',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'device_model_product');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    public function getLabelAttribute(): string
    {
        return trim($this->brand . ' ' . $this->model_name);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getCameraMaskUrlAttribute(): ?string
    {
        return $this->camera_mask_path ? '/storage/' . ltrim($this->camera_mask_path, '/') : null;
    }
}
