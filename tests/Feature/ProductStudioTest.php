<?php

namespace Tests\Feature;

use App\Models\Design;
use App\Models\ProductVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_studio_default_and_each_product_slug_use_the_matching_preview(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/studio')
            ->assertOk()
            ->assertSee('data-studio-preview="shirt"', false)
            ->assertSee('Kaos RedMango', false);

        $previews = [
            'kaos-redmango' => 'shirt',
            'mug-keramik' => 'mug',
            'tote-bag-canvas' => 'tote',
            'hoodie-jumper' => 'hoodie',
            'tumbler-vacuum' => 'tumbler',
            'casing-armor' => 'phone-case',
        ];

        foreach ($previews as $slug => $preview) {
            $this->get('/studio/'.$slug)
                ->assertOk()
                ->assertSee('data-studio-preview="'.$preview.'"', false)
                ->assertSee('data-preview="'.$preview.'"', false);
        }
    }

    public function test_each_detail_page_links_to_its_matching_studio_and_preview_preserves_slug(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/produk/kaos-redmango')
            ->assertOk()
            ->assertSee('fixed inset-x-0 bottom-0', false)
            ->assertSee('z-[80]', false)
            ->assertSee('md:sticky md:inset-auto', false)
            ->assertSee('pb-[calc(7rem+env(safe-area-inset-bottom))]', false);

        $slugs = [
            'kaos-redmango',
            'mug-keramik',
            'tote-bag-canvas',
            'hoodie-jumper',
            'tumbler-vacuum',
            'casing-armor',
        ];

        foreach ($slugs as $slug) {
            $this->get('/produk/'.$slug)
                ->assertOk()
                ->assertSee('/studio/'.$slug, false)
                ->assertSee('<a href="'.route('studio', ['product' => $slug]).'"', false)
                ->assertSee(':href="window.productStudioUrl()"', false)
                ->assertSee('window.productStudioUrl = () => $data.studioUrl', false)
                ->assertSee('selectedColor)}&size=${encodeURIComponent(this.selectedSize)', false);

            $this->get('/studio/pratinjau/simpan?product='.$slug)
                ->assertOk()
                ->assertSee('/studio/'.$slug, false)
                ->assertSee('data-studio-layout', false);
        }
    }

    public function test_unknown_studio_slug_returns_not_found(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/studio/produk-tidak-dikenal')->assertNotFound();
    }

    public function test_shirt_and_hoodie_are_the_only_studios_with_apparel_sizing(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/studio/kaos-redmango')->assertSee('Ukuran:', false);
        $this->get('/studio/hoodie-jumper')->assertSee('Ukuran:', false);
        $this->get('/studio/mug-keramik')->assertDontSee('Ukuran:', false);
        $this->get('/studio/tote-bag-canvas')->assertDontSee('Ukuran:', false);
        $this->get('/studio/tumbler-vacuum')->assertDontSee('Ukuran:', false);
        $this->get('/studio/casing-armor')->assertDontSee('Ukuran:', false);
    }

    public function test_editor_and_review_use_product_specific_safe_area_mappings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $areas = [
            'kaos-redmango' => ['shirt', 'Area Cetak A3', 'Sisi Depan'],
            'mug-keramik' => ['mug', 'Area Cetak Muka', 'Muka Mug'],
            'tote-bag-canvas' => ['tote', 'Area Cetak Tas', 'Sisi Depan Tas'],
            'hoodie-jumper' => ['hoodie', 'Area Cetak Torso', 'Sisi Depan'],
            'casing-armor' => ['phone-case', 'Area Cetak Belakang', 'Panel Belakang'],
            'tumbler-vacuum' => ['tumbler', 'Area Cetak Badan', 'Badan Utama'],
        ];

        foreach ($areas as $slug => [$preview, $label, $side]) {
            $this->get('/studio/'.$slug)
                ->assertOk()
                ->assertSee('data-safe-area="'.$preview.'"', false)
                ->assertSee('data-safe-label="'.$label.'"', false)
                ->assertSee('data-safe-side="'.$side.'"', false);

            $this->get('/studio/pratinjau/simpan?product='.$slug)
                ->assertOk()
                ->assertSee('data-safe-area="'.$preview.'"', false)
                ->assertSee('data-safe-label="'.$label.'"', false)
                ->assertSee('data-safe-side="'.$side.'"', false);
        }
    }

    public function test_seeded_variants_cover_all_products_and_studio_receives_selected_variant(): void
    {
        $this->seed(DatabaseSeeder::class);

        $expected = [
            'kaos-redmango' => 25,
            'hoodie-jumper' => 30,
            'mug-keramik' => 5,
            'tote-bag-canvas' => 5,
            'tumbler-vacuum' => 5,
            'casing-armor' => 5,
        ];

        foreach ($expected as $slug => $count) {
            $product = \App\Models\Product::where('slug', $slug)->firstOrFail();
            $this->assertSame($count, ProductVariant::where('product_id', $product->id)->count());
        }

        $this->get('/studio/kaos-redmango?color=Merah&size=XL')
            ->assertOk()
            ->assertSee("selectedColor: 'Merah'", false)
            ->assertSee("selectedSize: 'XL'", false)
            ->assertSee(':value="variantId"', false)
            ->assertSee('option.size === this.selectedSize', false)
            ->assertDontSee("activeTool = 'warna'", false)
            ->assertDontSee('Warna Kaos', false);

        $this->get('/studio/kaos-redmango')
            ->assertSee("canvasText: ''", false)
            ->assertSee('Area cetak kosong · tambahkan teks, gambar, atau clipart', false)
            ->assertDontSee('KREASI SPESIAL', false);

        $this->get('/studio/pratinjau/simpan?product=kaos-redmango')
            ->assertDontSee('KREASI SPESIAL', false)
            ->assertSee('Belum ada desain tersimpan.', false);
    }

    public function test_saved_design_persists_and_renders_uploaded_artwork_on_preview(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $variant = ProductVariant::whereHas('product', fn ($query) => $query->where('slug', 'kaos-redmango'))
            ->where('color_name', 'Merah')
            ->where('size', 'XL')
            ->firstOrFail();

        $response = $this->post(route('studio.save'), [
            'product' => 'kaos-redmango',
            'variant_id' => $variant->id,
            'custom_text' => 'GARUDA',
            'text_color' => '#191c1d',
            'clipart' => '★',
            'rotation' => 45,
            'scale' => 1.2,
            'uploaded_image' => UploadedFile::fake()->image('desain.jpg', 400, 400),
        ]);

        $design = Design::latest('id')->firstOrFail();
        $response->assertRedirect(route('studio.preview', [
            'product' => 'kaos-redmango',
            'design' => $design->id,
        ]));

        $this->assertDatabaseHas('designs', [
            'id' => $design->id,
            'product_id' => $variant->product_id,
            'custom_text' => 'GARUDA',
            'text_color' => '#191c1d',
            'rotation' => 45,
        ]);
        $this->assertSame($variant->id, $design->metadata['product_variant_id']);
        $this->assertSame('★', $design->metadata['clipart']);
        $this->assertSame('XL', $design->metadata['product_size']);

        $this->get(route('studio.preview', ['product' => 'kaos-redmango', 'design' => $design->id]))
            ->assertOk()
            ->assertSee('data-saved-text="GARUDA"', false)
            ->assertSee('data-saved-clipart="★"', false)
            ->assertSee('data-saved-upload', false)
            ->assertSee('max-h-[55%] max-w-[82%]', false)
            ->assertSee('Warna: Merah', false)
            ->assertSee('Ukuran: XL', false)
            ->assertDontSee('>KREASI SPESIAL</span>', false);
    }

    public function test_saving_an_empty_canvas_does_not_create_default_sample_text(): void
    {
        $this->seed(DatabaseSeeder::class);
        $variant = ProductVariant::whereHas('product', fn ($query) => $query->where('slug', 'kaos-redmango'))
            ->where('color_name', 'Merah')
            ->where('size', 'M')
            ->firstOrFail();

        $response = $this->post(route('studio.save'), [
            'product' => 'kaos-redmango',
            'variant_id' => $variant->id,
            'custom_text' => '',
            'text_color' => '#F26B45',
            'clipart' => '',
        ]);
        $design = Design::latest('id')->firstOrFail();

        $response->assertRedirect(route('studio.preview', [
            'product' => 'kaos-redmango',
            'design' => $design->id,
        ]));
        $this->assertNull($design->custom_text);
        $this->assertSame($variant->id, $design->metadata['product_variant_id']);
        $this->assertSame('M', $design->metadata['product_size']);

        $this->get(route('studio.preview', ['product' => 'kaos-redmango', 'design' => $design->id]))
            ->assertOk()
            ->assertDontSee('KREASI SPESIAL', false)
            ->assertDontSee('data-saved-text', false);
    }
}
