<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrintSide extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'side_key',
        'label',
        'description',
        'mockup_image_path',
        'area_top_pct',
        'area_left_pct',
        'area_width_pct',
        'area_height_pct',
        'min_image_width_px',
        'min_image_height_px',
        'max_file_size_kb',
        'extra_price',
        'is_active',
    ];

    protected $casts = [
        'area_top_pct' => 'float',
        'area_left_pct' => 'float',
        'area_width_pct' => 'float',
        'area_height_pct' => 'float',
        'min_image_width_px' => 'integer',
        'min_image_height_px' => 'integer',
        'max_file_size_kb' => 'integer',
        'extra_price' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
