<?php

namespace Database\Seeders;

use App\Models\DeviceModel;
use App\Models\Product;
use App\Models\ProductPrintSide;
use App\Models\StudioAsset;
use App\Models\StudioAssetCategory;
use App\Services\StudioConfigService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update mockup_type, requires_device_model, and printSides for all products
        $configs = [
            'kaos-redmango' => [
                'mockup_type' => 'shirt',
                'requires_device_model' => false,
                'sides' => [
                    ['depan', 'Sisi Depan A3', '32 × 48 cm DTF', 20, 25, 50, 62, 0],
                    ['belakang', 'Sisi Belakang A3', 'Punggung 32 × 48 cm', 18, 25, 50, 64, 15000],
                ],
            ],
            'hoodie-jumper' => [
                'mockup_type' => 'hoodie',
                'requires_device_model' => false,
                'sides' => [
                    ['depan', 'Area Cetak Torso', 'Di atas saku kangguru', 38, 31, 38, 28, 0],
                ],
            ],
            'mug-keramik' => [
                'mockup_type' => 'mug',
                'requires_device_model' => false,
                'sides' => [
                    ['muka', 'Area Cetak Muka', 'Sublimasi 20 × 8.5 cm', 31, 25, 50, 49, 0],
                ],
            ],
            'tote-bag-canvas' => [
                'mockup_type' => 'tote',
                'requires_device_model' => false,
                'sides' => [
                    ['depan', 'Area Cetak Tas', 'DTF A4 Depan Tas', 42, 25, 50, 43, 0],
                ],
            ],
            'tumbler-vacuum' => [
                'mockup_type' => 'tumbler',
                'requires_device_model' => false,
                'sides' => [
                    ['badan', 'Badan Tumbler', 'Laser / UV 15 × 3 cm', 27, 36, 28, 49, 0],
                ],
            ],
            'casing-armor' => [
                'mockup_type' => 'phone-case',
                'requires_device_model' => true,
                'sides' => [
                    ['panel_belakang', 'Panel Belakang Casing', 'UV Emboss Full Plate', 38, 34, 32, 30, 0],
                ],
            ],
        ];

        foreach ($configs as $slug => $cfg) {
            $product = Product::where('slug', $slug)->first();
            if (! $product) {
                continue;
            }
            $product->update([
                'is_customizable' => true,
                'requires_device_model' => $cfg['requires_device_model'],
                'mockup_type' => $cfg['mockup_type'],
            ]);

            foreach ($cfg['sides'] as [$key, $label, $desc, $top, $left, $w, $h, $extra]) {
                ProductPrintSide::updateOrCreate(
                    ['product_id' => $product->id, 'side_key' => $key],
                    [
                        'label' => $label,
                        'description' => $desc,
                        'area_top_pct' => $top,
                        'area_left_pct' => $left,
                        'area_width_pct' => $w,
                        'area_height_pct' => $h,
                        'min_image_width_px' => 300,
                        'min_image_height_px' => 300,
                        'max_file_size_kb' => 25600,
                        'extra_price' => $extra,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 2. Device Models for Casing HP
        $devicesData = [
            ['Apple', 'iPhone 15 Pro Max', 'apple-iphone-15-pro-max', 5000],
            ['Apple', 'iPhone 15 / 15 Pro', 'apple-iphone-15', 0],
            ['Apple', 'iPhone 14', 'apple-iphone-14', 0],
            ['Samsung', 'Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra', 5000],
            ['Samsung', 'Galaxy A55 5G', 'samsung-galaxy-a55', 0],
            ['Xiaomi', 'Redmi Note 13 Pro', 'xiaomi-redmi-note-13-pro', 0],
            ['OPPO', 'Reno 11 5G', 'oppo-reno-11', 0],
        ];

        $casingProduct = Product::where('slug', 'casing-armor')->first();
        $deviceIds = [];
        foreach ($devicesData as [$brand, $modelName, $slug, $extraPrice]) {
            $dev = DeviceModel::updateOrCreate(
                ['slug' => $slug],
                [
                    'brand' => $brand,
                    'model_name' => $modelName,
                    'additional_price' => $extraPrice,
                    'stock' => 100,
                    'low_stock_threshold' => 10,
                    'is_active' => true,
                ]
            );
            $deviceIds[] = $dev->id;
        }
        if ($casingProduct) {
            $casingProduct->deviceModels()->syncWithoutDetaching($deviceIds);
        }

        // 3. Studio Asset Categories & Default SVG Clipart Assets
        $catBadges = StudioAssetCategory::updateOrCreate(
            ['slug' => 'badge-ilustrasi'],
            ['name' => 'Badge & Ikon', 'sort_order' => 1, 'is_active' => true]
        );
        $catStreetwear = StudioAssetCategory::updateOrCreate(
            ['slug' => 'streetwear'],
            ['name' => 'Streetwear', 'sort_order' => 2, 'is_active' => true]
        );

        $svgAssets = [
            [
                'cat' => $catBadges->id,
                'title' => 'Sparkle Star',
                'type' => 'clipart',
                'file' => 'studio-assets/sparkle-star.svg',
                'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><path fill="#F26B45" d="M60 6l12 38 38 12-38 12-12 38-12-38-38-12 38-12z"/></svg>',
            ],
            [
                'cat' => $catBadges->id,
                'title' => 'Heart Craft',
                'type' => 'clipart',
                'file' => 'studio-assets/heart-craft.svg',
                'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><path fill="#E11D48" d="M60 102S14 73 14 40a24 24 0 0 1 46-10 24 24 0 0 1 46 10c0 33-46 62-46 62z"/></svg>',
            ],
            [
                'cat' => $catStreetwear->id,
                'title' => 'Thunder Bolt',
                'type' => 'clipart',
                'file' => 'studio-assets/thunder-bolt.svg',
                'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><path fill="#F59E0B" stroke="#191C1D" stroke-width="5" d="M70 8L22 68h36L48 112l50-60H62z"/></svg>',
            ],
            [
                'cat' => $catStreetwear->id,
                'title' => 'Retro Stamp',
                'type' => 'template',
                'file' => 'studio-assets/retro-stamp.svg',
                'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 140 140"><circle cx="70" cy="70" r="60" fill="none" stroke="#006972" stroke-width="8"/><circle cx="70" cy="70" r="46" fill="#E0F2F1"/><text x="70" y="76" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="18" fill="#006972">ORIGINAL</text></svg>',
            ],
        ];

        foreach ($svgAssets as $item) {
            Storage::disk('public')->put($item['file'], $item['svg']);
            StudioAsset::updateOrCreate(
                ['file_path' => $item['file']],
                [
                    'studio_asset_category_id' => $item['cat'],
                    'title' => $item['title'],
                    'type' => $item['type'],
                    'mime_type' => 'image/svg+xml',
                    'is_active' => true,
                ]
            );
        }

        app(StudioConfigService::class)->flushAllProducts();
        app(StudioConfigService::class)->flushAssets();
    }
}
