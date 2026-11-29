<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private StockService $stockService) {}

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

        $dbProducts = Product::active()->with(['category', 'variants', 'deviceModels'])->get();
        if ($dbProducts->isNotEmpty()) {
            $products = $dbProducts->map(function ($item) {
                $stock = $this->stockService->catalogAvailability($item);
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
                    'stock' => $stock,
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
                    'stock' => ['tracked' => false, 'available' => null, 'status' => 'untracked', 'label' => 'Stok Tersedia', 'in_stock' => true, 'low_stock' => false],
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
        $dbProduct = Product::where('slug', $slug)
            ->with(['variants', 'category', 'deviceModels', 'questions.user', 'reviews.user'])
            ->first();
        abort_unless($dbProduct, 404);

        $previewType = $this->previewType($slug);
        $isApparel = in_array($previewType, ['shirt', 'hoodie'], true);

        $sizes = $isApparel
            ? $dbProduct->variants
                ->pluck('size')
                ->filter(fn ($size) => $size && $size !== 'One Size')
                ->unique()
                ->sortBy(fn ($size) => array_search($size, ['S', 'M', 'L', 'XL', 'XXL', '3XL'], true))
                ->values()
                ->all()
            : [];

        if ($isApparel && $sizes === []) {
            $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
        }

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
            'preview_type' => $previewType,
            'sizes' => $sizes,
            'stock' => $this->stockService->catalogAvailability($dbProduct),
            'track_stock' => (bool) $dbProduct->track_stock,
            'product_stock' => (int) $dbProduct->stock,
            'low_stock_threshold' => (int) $dbProduct->low_stock_threshold,
            'requires_device_model' => (bool) $dbProduct->requires_device_model,
            'device_stock' => (int) $dbProduct->deviceModels->where('is_active', true)->sum('stock'),
            'variants' => $dbProduct->variants->map(fn ($variant) => [
                'id' => $variant->id,
                'color' => $variant->color_name,
                'size' => $variant->size,
                'mockup_image_url' => $variant->mockup_image_url,
                'stock' => max(0, (int) $variant->stock),
                'threshold' => (int) $variant->low_stock_threshold,
                'in_stock' => (int) $variant->stock > 0,
                'low_stock' => (int) $variant->stock > 0 && (int) $variant->stock <= (int) $variant->low_stock_threshold,
            ])->values()->all(),
            'specs' => [
                ['title' => $dbProduct->material, 'desc' => $dbProduct->description],
                ['title' => 'Teknik Cetak', 'desc' => $dbProduct->print_technique],
                ['title' => $dbProduct->print_area_spec, 'desc' => 'Desain dicetak aman sesuai area produksi untuk '.$dbProduct->name.'.'],
            ],
        ];

        // Questions & Reviews — pass raw collections to the view
        $questions = $dbProduct->questions()->with('user')->get();
        $reviews   = $dbProduct->reviews()->with('user')->get();

        $reviewStats = [
            'avg'   => round($reviews->avg('rating'), 1) ?: 0,
            'count' => $reviews->count(),
            'dist'  => collect([5,4,3,2,1])->mapWithKeys(fn ($star) => [
                $star => $reviews->where('rating', $star)->count(),
            ])->all(),
        ];

        return view('pages.product-detail', compact('product', 'questions', 'reviews', 'reviewStats'));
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
                'image' => $variant->mockup_image_url,
                'stock' => (int) $product->variants
                    ->where('color_name', $variant->color_name)
                    ->sum('stock'),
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
