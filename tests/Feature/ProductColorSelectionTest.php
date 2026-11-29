<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CatalogImageBase64Seeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ProductColorVariantsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use App\Models\ProductVariant;
use Tests\TestCase;

class ProductColorSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_uses_distinct_recolorable_previews(): void
    {
        $this->seed(DatabaseSeeder::class);

        $previews = [
            'mug-keramik' => 'mug',
            'tote-bag-canvas' => 'tote',
            'hoodie-jumper' => 'hoodie',
            'casing-armor' => 'phone-case',
            'tumbler-vacuum' => 'tumbler',
        ];

        foreach ($previews as $slug => $previewType) {
            $this->get(route('products.show', ['slug' => $slug]))
                ->assertOk()
                ->assertSee('data-preview-type="' . $previewType . '"', false)
                ->assertSee('data-preview="' . $previewType . '"', false)
                ->assertSee(':fill="colorHex"', false)
                ->assertSee('Pilih Warna Produk:', false);
        }
    }

    public function test_all_products_have_multiple_seeded_color_choices(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (ProductColorVariantsSeeder::PALETTES as $slug => $palette) {
            $product = Product::where('slug', $slug)->firstOrFail();

            $this->assertSame(
                count($palette['colors']),
                $product->variants->unique('color_name')->count(),
                "Jumlah warna untuk {$slug} tidak sesuai.",
            );

            $response = $this->get(route('products.show', ['slug' => $slug]))
                ->assertOk()
                ->assertSee('Pilih Warna Produk:');

            foreach ($palette['colors'] as [$colorName, $colorHex]) {
                $response->assertSee($colorName)->assertSee($colorHex);
            }
        }
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get(route('products.show', ['slug' => 'produk-tidak-dikenal']))
            ->assertNotFound();
    }

    public function test_product_guides_and_apparel_sizing_follow_preview_type(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('products.show', ['slug' => 'mug-keramik']))
            ->assertOk()
            ->assertSee('previewType === \'mug\'', false)
            ->assertSee('top-[34%]', false)
            ->assertSee('border-[3px]', false)
            ->assertSee('bg-white/95', false)
            ->assertSee('Pada muka mug', false)
            ->assertSee('x-show="previewType === \'shirt\' || previewType === \'hoodie\'"', false);

        $this->get(route('products.show', ['slug' => 'tote-bag-canvas']))
            ->assertOk()
            ->assertSee('bottom-[16%]', false)
            ->assertSee('Pada depan tas', false);

        $this->get(route('products.show', ['slug' => 'hoodie-jumper']))
            ->assertOk()
            ->assertSee('bottom-[35%]', false)
            ->assertSee('Di atas saku kanguru', false)
            ->assertSee('Pilih Ukuran:', false);

        $this->get(route('products.show', ['slug' => 'casing-armor']))
            ->assertOk()
            ->assertSee('top-[38%]', false)
            ->assertSee('Jauh dari modul kamera', false);

        $this->get(route('products.show', ['slug' => 'tumbler-vacuum']))
            ->assertOk()
            ->assertSee('top-[27%]', false)
            ->assertSee('bottom-[24%]', false)
            ->assertSee('Di badan, jauh dari tutup dan alas', false);

        $this->get(route('products.show', ['slug' => 'kaos-redmango']))
            ->assertOk()
            ->assertSee('Area Cetak A3', false)
            ->assertSee('Maksimal 32 x 48 cm', false)
            ->assertSee('x-show="previewType === \'shirt\'"', false);
    }

    public function test_product_color_swatches_use_the_seeded_variant_colors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('products', [
            'slug' => 'kaos-redmango',
            'image_url' => 'https://ciptaloka-preview.s3.amazonaws.com/product/items/ngzd6w65d6n3xYzZvm9.jpg',
        ]);

        $this->get(route('products.show', ['slug' => 'kaos-redmango']))
            ->assertOk()
            ->assertSee("selectedColor: 'Putih'", false)
            ->assertSee('Merah', false)
            ->assertSee('#DC2626', false);
    }

    public function test_catalog_image_seeder_stores_data_uris(): void
    {
        $this->seed(DatabaseSeeder::class);
        Http::fake([
            '*' => Http::response('sample-image-bytes', 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $this->seed(CatalogImageBase64Seeder::class);

        $this->assertDatabaseHas('products', [
            'slug' => 'kaos-redmango',
            'image_base64' => 'data:image/jpeg;base64,' . base64_encode('sample-image-bytes'),
        ]);
        $this->assertSame(
            'data:image/jpeg;base64,' . base64_encode('sample-image-bytes'),
            Product::where('slug', 'kaos-redmango')->firstOrFail()->image_src,
        );
    }
}
