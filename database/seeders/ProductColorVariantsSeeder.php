<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\MockupSvgService;
use App\Services\StudioConfigService;
use Illuminate\Database\Seeder;

class ProductColorVariantsSeeder extends Seeder
{
    /**
     * Palet warna per produk. Warna pertama adalah warna default yang tampil
     * saat halaman detail/Studio pertama kali dibuka.
     *
     * @var array<string, array{prefix: string, sizes: array<int, string>, colors: array<int, array{0: string, 1: string}>}>
     */
    public const PALETTES = [
        'kaos-redmango' => [
            'prefix' => 'RM',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => [
                ['Putih', '#FFFFFF'],
                ['Hitam', '#191C1D'],
                ['Merah', '#DC2626'],
                ['Navy', '#1E3A8A'],
                ['Kuning Mustard', '#FBBF24'],
            ],
        ],
        'hoodie-jumper' => [
            'prefix' => 'HJ',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => [
                ['Charcoal', '#374151'],
                ['Hitam', '#191C1D'],
                ['Navy', '#1E3A8A'],
                ['Maroon', '#7F1D1D'],
                ['Sage Green', '#4A7C59'],
                ['Cream', '#EFE7D3'],
            ],
        ],
        'mug-keramik' => [
            'prefix' => 'MK',
            'sizes' => ['One Size'],
            'colors' => [
                ['Putih', '#FFFFFF'],
                ['Hitam', '#191C1D'],
                ['Merah', '#DC2626'],
                ['Navy', '#1E3A8A'],
                ['Kuning Mustard', '#FBBF24'],
            ],
        ],
        'tote-bag-canvas' => [
            'prefix' => 'TB',
            'sizes' => ['One Size'],
            'colors' => [
                ['Natural', '#D6C7A5'],
                ['Hitam', '#191C1D'],
                ['Navy', '#1E3A8A'],
                ['Maroon', '#7F1D1D'],
                ['Sage Green', '#4A7C59'],
            ],
        ],
        'tumbler-vacuum' => [
            'prefix' => 'TV',
            'sizes' => ['One Size'],
            'colors' => [
                ['Stainless', '#C8CDD3'],
                ['Hitam', '#191C1D'],
                ['Putih', '#FFFFFF'],
                ['Navy', '#1E3A8A'],
                ['Rose Gold', '#B76E79'],
            ],
        ],
        'casing-armor' => [
            'prefix' => 'CA',
            'sizes' => ['One Size'],
            'colors' => [
                ['Hitam', '#191C1D'],
                ['Putih', '#FFFFFF'],
                ['Navy', '#1E3A8A'],
                ['Maroon', '#7F1D1D'],
                ['Transparan', '#D9E2EC'],
            ],
        ],
    ];

    public function run(): void
    {
        foreach (self::PALETTES as $slug => $palette) {
            $product = Product::where('slug', $slug)->first();

            if (! $product) {
                continue;
            }

            foreach ($palette['colors'] as [$colorName, $colorHex]) {
                foreach ($palette['sizes'] as $size) {
                    ProductVariant::firstOrCreate(
                        [
                            'product_id' => $product->id,
                            'color_name' => $colorName,
                            'size' => $size,
                        ],
                        [
                            'color_hex' => $colorHex,
                            'sku' => "{$palette['prefix']}-{$colorName}-{$size}",
                            'stock' => 150,
                            'low_stock_threshold' => 10,
                            'additional_price' => $size === 'XXL' ? 5000 : 0,
                        ],
                    );
                }
            }

            // Saat seeding di aplikasi (bukan unit test), langsung buat gambar
            // mockup SVG per warna agar frontend tidak perlu langkah tambahan.
            if (! app()->runningUnitTests()) {
                app(MockupSvgService::class)->generateForProduct($product);
            }
        }

        app(StudioConfigService::class)->flushAllProducts();
    }
}
