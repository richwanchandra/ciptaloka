<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display 02 Katalog Produk - Ciptaloka Mobile (Figma Frame 102:2454)
     */
    public function index(Request $request)
    {
        $category = $request->query('category', 'semua');
        $selectedCategory = match ($category) {
            'kaos-jaket' => 'kaos',
            'mug-botol' => 'mug',
            'home-decor' => 'decor',
            default => $category,
        };
        $search = $request->query('q', '');

        $dbProducts = Product::active()->with('category')->get();
        if ($dbProducts->isNotEmpty()) {
            $products = $dbProducts->map(function ($item) {
                $catSlug = 'semua';
                if ($item->category) {
                    if (str_contains($item->category->slug, 'kaos')) {
                        $catSlug = 'kaos';
                    } elseif (str_contains($item->category->slug, 'mug')) {
                        $catSlug = 'mug';
                    } elseif (str_contains($item->category->slug, 'decor')) {
                        $catSlug = 'decor';
                    }
                }
                return [
                    'name' => $item->name,
                    'category' => $catSlug,
                    'price' => $item->formatted_price,
                    'min_order' => $item->min_order . ' pcs',
                    'rating' => (string) $item->rating,
                    'slug' => $item->slug,
                    'image' => $item->image_src,
                ];
            })->toArray();
        } else {
            $products = [
                [
                    'name' => 'Kaos O-Neck RedMango Premium',
                    'category' => 'kaos',
                    'price' => 'Rp59.000',
                    'min_order' => '1 pcs',
                    'rating' => '4.9',
                    'slug' => 'kaos-redmango',
                    'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
                ],
            ];
        }

        return view('pages.catalog', compact('products', 'selectedCategory', 'search'));
    }

    /**
     * Display 03 Detail Produk - Kaos RedMango (Figma Frame 102:2052)
     */
    public function show($slug = 'kaos-redmango')
    {
        $dbProduct = Product::where('slug', $slug)->with(['variants', 'category'])->first();
        abort_unless($dbProduct, 404);

        $product = [
            'slug' => $dbProduct->slug,
            'name' => $dbProduct->name,
            'category_name' => $dbProduct->category?->name ?? 'Produk Ciptaloka',
            'material' => $dbProduct->material,
            'print_technique' => $dbProduct->print_technique,
            'sub' => 'Unisex • ' . $dbProduct->material,
            'price' => $dbProduct->formatted_price,
            'raw_price' => $dbProduct->base_price,
            'rating' => (string) $dbProduct->rating,
            'reviews_count' => $dbProduct->reviews_count,
            'description' => $dbProduct->description,
            'colors' => $this->colorPalette($dbProduct),
            'preview_type' => $this->previewType($slug),
            'sizes' => in_array($slug, ['kaos-redmango', 'hoodie-jumper'], true)
                ? ['S', 'M', 'L', 'XL', 'XXL']
                : [],
            'specs' => [
                ['title' => $dbProduct->material, 'desc' => $dbProduct->description],
                ['title' => 'Teknik Cetak', 'desc' => $dbProduct->print_technique],
                ['title' => $dbProduct->print_area_spec, 'desc' => 'Desain dicetak aman sesuai area produksi untuk '.$dbProduct->name.'.'],
            ],
        ];

        return view('pages.product-detail', compact('product'));
    }

    private function previewType(string $slug): string
    {
        return match ($slug) {
            'mug-keramik' => 'mug',
            'tote-bag-canvas' => 'tote',
            'hoodie-jumper' => 'hoodie',
            'casing-armor' => 'phone-case',
            'tumbler-vacuum' => 'tumbler',
            'kaos-redmango' => 'shirt',
            default => 'shirt',
        };
    }

    /**
     * Palet warna dasar kaos beserta hex untuk recoloring mockup secara dinamis.
     * Isi nilai 'image' bila foto mockup per-warna sudah tersedia (hasil generate),
     * maka gambar akan otomatis dipakai menggantikan SVG warna dinamis.
     */
    private function colorPalette(?Product $product = null): array
    {
        $colors = $product?->variants
            ->unique('color_name')
            ->map(fn ($variant) => [
                'name' => $variant->color_name,
                'hex' => $variant->color_hex,
                'image' => null,
            ])
            ->values()
            ->all() ?? [];

        if ($colors !== []) {
            return $colors;
        }

        $fallback = match ($product?->slug) {
            'mug-keramik' => [['name' => 'Putih', 'hex' => '#FFFFFF', 'image' => null]],
            'tote-bag-canvas' => [['name' => 'Natural', 'hex' => '#D6C7A5', 'image' => null]],
            'hoodie-jumper' => [['name' => 'Charcoal', 'hex' => '#374151', 'image' => null]],
            'tumbler-vacuum' => [['name' => 'Stainless', 'hex' => '#C8CDD3', 'image' => null]],
            'casing-armor' => [['name' => 'Hitam', 'hex' => '#191C1D', 'image' => null]],
            default => [
                ['name' => 'Putih', 'hex' => '#FFFFFF', 'image' => null],
                ['name' => 'Hitam', 'hex' => '#191C1D', 'image' => null],
                ['name' => 'Merah', 'hex' => '#DC2626', 'image' => null],
                ['name' => 'Navy', 'hex' => '#1E3A8A', 'image' => null],
                ['name' => 'Kuning Mustard', 'hex' => '#FBBF24', 'image' => null],
            ],
        };

        return $fallback;
    }
}
