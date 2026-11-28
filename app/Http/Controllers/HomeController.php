<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display 01 Beranda - Ciptaloka Mobile (Figma Frame 102:1784)
     */
    public function index()
    {
        $dbCategories = Category::active()->get();
        if ($dbCategories->isNotEmpty()) {
            $categories = $dbCategories->map(fn ($cat) => [
                'name' => $cat->name,
                'sub' => $cat->subtitle,
                'image' => $cat->image_src,
                'slug' => $cat->slug,
            ])->toArray();
        } else {
            $categories = [
                ['name' => 'Kaos & Jaket', 'sub' => '30+ Varian', 'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80', 'slug' => 'kaos-jaket'],
                ['name' => 'Mug & Botol', 'sub' => 'Tahan Panas', 'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=300&auto=format&fit=crop&q=80', 'slug' => 'mug-botol'],
                ['name' => 'Aksesoris', 'sub' => 'Pin & Gantungan', 'image' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=300&auto=format&fit=crop&q=80', 'slug' => 'aksesoris'],
                ['name' => 'Home Decor', 'sub' => 'Bantal & Kanvas', 'image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=300&auto=format&fit=crop&q=80', 'slug' => 'home-decor'],
                ['name' => 'Cetak Foto', 'sub' => 'Pigura & Polaroid', 'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=300&auto=format&fit=crop&q=80', 'slug' => 'cetak-foto'],
                ['name' => 'Casing HP', 'sub' => 'Semua Tipe', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=300&auto=format&fit=crop&q=80', 'slug' => 'casing-hp'],
            ];
        }

        $dbProducts = Product::featured()->with('category')->get();
        if ($dbProducts->isNotEmpty()) {
            $featuredProducts = $dbProducts->map(fn ($item) => [
                'name' => $item->name,
                'category' => $item->category ? $item->category->name : 'Custom Satuan',
                'price' => $item->formatted_price,
                'rating' => (string) $item->rating,
                'reviews' => $item->reviews_count >= 1000 ? round($item->reviews_count / 1000, 1) . 'k' : (string) $item->reviews_count,
                'image' => $item->image_src,
                'slug' => $item->slug,
            ])->toArray();
        } else {
            $featuredProducts = [
                [
                    'name' => 'Kaos Polos Premium O-Neck',
                    'category' => 'Custom Satuan',
                    'price' => 'Rp59.000',
                    'rating' => '4.9',
                    'reviews' => '1.2k',
                    'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
                    'slug' => 'kaos-redmango',
                ],
                [
                    'name' => 'Mug Keramik Coating Putih',
                    'category' => 'Mug & Botol',
                    'price' => 'Rp35.000',
                    'rating' => '4.8',
                    'reviews' => '840',
                    'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=300&auto=format&fit=crop&q=80',
                    'slug' => 'mug-keramik',
                ],
            ];
        }

        return view('pages.home', compact('categories', 'featuredProducts'));
    }
}
