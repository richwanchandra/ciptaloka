<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudioAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'studio_asset_category_id',
        'title',
        'type',
        'file_path',
        'mime_type',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = ['file_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(StudioAssetCategory::class, 'studio_asset_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFileUrlAttribute(): string
    {
        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://') || str_starts_with($this->file_path, '/')) {
            return $this->file_path;
        }
        return '/storage/' . ltrim($this->file_path, '/');
    }
}
