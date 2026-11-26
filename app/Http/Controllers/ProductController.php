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
        $selectedCategory = $request->query('category', 'semua');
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
                    'image' => $item->image_url,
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
        $dbProduct = Product::where('slug', $slug)->with('variants')->first();

        if ($dbProduct) {
            $product = [
                'name' => $dbProduct->name,
                'sub' => 'Unisex • ' . $dbProduct->material,
                'price' => $dbProduct->formatted_price,
                'raw_price' => $dbProduct->base_price,
                'rating' => (string) $dbProduct->rating,
                'reviews_count' => $dbProduct->reviews_count,
                'description' => $dbProduct->description,
                'colors' => $this->colorPalette(),
                'sizes' => ['S', 'M', 'L', 'XL', '2XL', '3XL'],
                'specs' => [
                    [
                        'title' => $dbProduct->material,
                        'desc' => 'Serat kapas alami 100%, gramasi pas tidak menerawang, sejuk saat dipakai harian di iklim tropis.',
                    ],
                    [
                        'title' => 'Jahitan Rantai Standar Ekspor',
                        'desc' => 'Double stitching di bagian rib leher, pundak rantai kuat, dan presisi hem bawah anti melar.',
                    ],
                    [
                        'title' => 'Tanpa Minimal Order',
                        'desc' => 'Cocok untuk kreasi satuan, kado unik, maupun pesanan seragam komunitas skala ribuan.',
                    ],
                ],
            ];
        } else {
            $product = [
                'name' => 'Kaos O-Neck RedMango Premium',
                'sub' => 'Unisex • Cotton Combed 24s Reaktif',
                'price' => 'Rp59.000',
                'raw_price' => 59000,
                'rating' => '4.9',
                'reviews_count' => 1248,
                'description' => 'Satu kaos, cerita versimu. Tambahkan gambar atau tulisan melalui Online Editor secara instan tanpa minimum order.',
                'colors' => $this->colorPalette(),
                'sizes' => ['S', 'M', 'L', 'XL', '2XL'],
                'specs' => [],
            ];
        }

        return view('pages.product-detail', compact('product'));
    }

    /**
     * Palet warna dasar kaos beserta hex untuk recoloring mockup secara dinamis.
     * Isi nilai 'image' bila foto mockup per-warna sudah tersedia (hasil generate),
     * maka gambar akan otomatis dipakai menggantikan SVG warna dinamis.
     */
    private function colorPalette(): array
    {
        return [
            ['name' => 'Putih',          'hex' => '#ffffff', 'image' => null],
            ['name' => 'Hitam',          'hex' => '#191c1d', 'image' => null],
            ['name' => 'Merah',          'hex' => '#dc2626', 'image' => null],
            ['name' => 'Navy',           'hex' => '#0e2b4f', 'image' => null],
            ['name' => 'Kuning Mustard', 'hex' => '#fbbf24', 'image' => null],
        ];
    }
}
