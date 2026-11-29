<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StudioAssetCategory;
use Illuminate\Support\Facades\Cache;

class StudioConfigService
{
    public const ASSETS_CACHE_KEY = 'studio.assets.active';

    public static function productCacheKey(string $slug): string
    {
        return "studio.product.{$slug}";
    }

    /**
     * Ambil konfigurasi produk kustom, sisi cetak, varian, dan tipe perangkat (ter-cache).
     */
    public function getProductConfig(string $slug): array
    {
        return Cache::remember(self::productCacheKey($slug), now()->addHours(6), function () use ($slug) {
            $product = Product::active()
                ->with([
                    'variants',
                    'printSides' => fn ($q) => $q->where('is_active', true),
                    'deviceModels' => fn ($q) => $q->where('is_active', true)->orderBy('brand')->orderBy('model_name'),
                ])
                ->where('slug', $slug)
                ->firstOrFail();

            $mockupType = $product->mockup_type ?: match ($product->slug) {
                'mug-keramik' => 'mug',
                'tote-bag-canvas' => 'tote',
                'hoodie-jumper' => 'hoodie',
                'casing-armor' => 'phone-case',
                'tumbler-vacuum' => 'tumbler',
                default => 'shirt',
            };

            $printSides = $product->printSides->isNotEmpty()
                ? $product->printSides->map(fn ($s) => [
                    'id' => $s->id,
                    'side_key' => $s->side_key,
                    'label' => $s->label,
                    'description' => $s->description,
                    'area_top_pct' => (float) $s->area_top_pct,
                    'area_left_pct' => (float) $s->area_left_pct,
                    'area_width_pct' => (float) $s->area_width_pct,
                    'area_height_pct' => (float) $s->area_height_pct,
                    'min_image_width_px' => (int) $s->min_image_width_px,
                    'min_image_height_px' => (int) $s->min_image_height_px,
                    'max_file_size_kb' => (int) $s->max_file_size_kb,
                    'extra_price' => (int) $s->extra_price,
                ])->values()->all()
                : [$this->defaultPrintSide($mockupType, $product->print_area_spec)];

            $colors = $product->variants
                ->unique('color_name')
                ->map(fn ($v) => ['name' => $v->color_name, 'hex' => $v->color_hex])
                ->values()
                ->all();

            if ($colors === []) {
                $colors = match ($mockupType) {
                    'mug' => [['name' => 'Putih', 'hex' => '#FFFFFF']],
                    'tote' => [['name' => 'Natural', 'hex' => '#D6C7A5']],
                    'hoodie' => [['name' => 'Charcoal', 'hex' => '#374151']],
                    'tumbler' => [['name' => 'Stainless', 'hex' => '#C8CDD3']],
                    'phone-case' => [['name' => 'Hitam', 'hex' => '#191C1D']],
                    default => [['name' => 'Putih', 'hex' => '#FFFFFF']],
                };
            }

            $sizes = $product->variants
                ->pluck('size')
                ->filter(fn ($s) => $s && $s !== 'One Size')
                ->unique()
                ->values()
                ->all();

            if ($sizes === [] && in_array($mockupType, ['shirt', 'hoodie'], true)) {
                $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
            }

            $deviceModels = $product->deviceModels
                ->map(fn ($d) => [
                    'id' => $d->id,
                    'brand' => $d->brand,
                    'model_name' => $d->model_name,
                    'slug' => $d->slug,
                    'camera_mask_url' => $d->camera_mask_url,
                    'additional_price' => (int) $d->additional_price,
                    'stock' => (int) $d->stock,
                    'low_stock_threshold' => (int) $d->low_stock_threshold,
                    'in_stock' => (int) $d->stock > 0,
                    'low_stock' => (int) $d->stock > 0 && (int) $d->stock <= (int) $d->low_stock_threshold,
                ])
                ->values()
                ->all();

            return [
                'product_id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'material' => $product->material,
                'print_area_spec' => $product->print_area_spec,
                'base_price' => (int) $product->base_price,
                'formatted_price' => $product->formatted_price,
                'stock' => (int) $product->stock,
                'low_stock_threshold' => (int) $product->low_stock_threshold,
                'track_stock' => (bool) $product->track_stock,
                'is_customizable' => (bool) $product->is_customizable,
                'requires_device_model' => (bool) $product->requires_device_model,
                'mockup_type' => $mockupType,
                'colors' => $colors,
                'sizes' => $sizes,
                'variants' => $product->variants->map(fn ($v) => [
                    'id' => $v->id,
                    'color' => $v->color_name,
                    'color_hex' => $v->color_hex,
                    'size' => $v->size,
                    'stock' => (int) $v->stock,
                    'low_stock_threshold' => (int) $v->low_stock_threshold,
                    'mockup_image_url' => $v->mockup_image_url,
                    'in_stock' => (int) $v->stock > 0,
                    'low_stock' => (int) $v->stock > 0 && (int) $v->stock <= (int) $v->low_stock_threshold,
                    'additional_price' => (int) $v->additional_price,
                ])->values()->all(),
                'print_sides' => $printSides,
                'device_models' => $deviceModels,
            ];
        });
    }

    /**
     * Ambil daftar kategori & aset studio aktif untuk panel clipart/template/font.
     */
    public function getActiveAssets(): array
    {
        return Cache::remember(self::ASSETS_CACHE_KEY, now()->addHours(6), function () {
            return StudioAssetCategory::active()
                ->with(['assets' => fn ($q) => $q->where('is_active', true)->orderBy('id', 'desc')])
                ->get()
                ->filter(fn ($cat) => $cat->assets->isNotEmpty())
                ->map(fn ($cat) => [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'assets' => $cat->assets->map(fn ($asset) => [
                        'id' => $asset->id,
                        'title' => $asset->title,
                        'type' => $asset->type,
                        'file_url' => $asset->file_url,
                        'file_path' => $asset->file_path,
                        'metadata' => $asset->metadata ?? [],
                    ])->values()->all(),
                ])
                ->values()
                ->all();
        });
    }

    public function flushProduct(string $slug): void
    {
        Cache::forget(self::productCacheKey($slug));
    }

    public function flushAllProducts(): void
    {
        Product::pluck('slug')->each(fn (string $slug) => $this->flushProduct($slug));
    }

    public function flushAssets(): void
    {
        Cache::forget(self::ASSETS_CACHE_KEY);
    }

    private function defaultPrintSide(string $mockupType, ?string $spec): array
    {
        $coords = match ($mockupType) {
            'mug' => ['top' => 31, 'left' => 25, 'width' => 50, 'height' => 49, 'label' => 'Area Cetak Muka', 'desc' => 'Jauh dari gagang dan alas mug'],
            'tote' => ['top' => 42, 'left' => 25, 'width' => 50, 'height' => 43, 'label' => 'Area Cetak Tas', 'desc' => 'Jauh dari tali dan jahitan tas'],
            'hoodie' => ['top' => 38, 'left' => 31, 'width' => 38, 'height' => 28, 'label' => 'Area Cetak Torso', 'desc' => 'Di dada, di atas saku kangguru'],
            'phone-case' => ['top' => 38, 'left' => 34, 'width' => 32, 'height' => 30, 'label' => 'Panel Belakang', 'desc' => 'Jauh dari modul kamera HP'],
            'tumbler' => ['top' => 27, 'left' => 36, 'width' => 28, 'height' => 49, 'label' => 'Badan Tumbler', 'desc' => 'Jauh dari tutup dan alas'],
            default => ['top' => 20, 'left' => 25, 'width' => 50, 'height' => 62, 'label' => $spec ?: 'Area Cetak A3', 'desc' => 'Jauh dari kerah dan jahitan'],
        };

        return [
            'id' => null,
            'side_key' => 'depan',
            'label' => $coords['label'],
            'description' => $coords['desc'],
            'area_top_pct' => $coords['top'],
            'area_left_pct' => $coords['left'],
            'area_width_pct' => $coords['width'],
            'area_height_pct' => $coords['height'],
            'min_image_width_px' => 300,
            'min_image_height_px' => 300,
            'max_file_size_kb' => 25600,
            'extra_price' => 0,
        ];
    }
}
