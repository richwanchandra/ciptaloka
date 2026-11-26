<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display 05 Keranjang & Checkout - Ciptaloka Mobile (Figma Frame 102:2239)
     */
    public function index()
    {
        $cartItems = [
            [
                'id' => 1,
                'name' => 'Kaos O-Neck RedMango Custom',
                'variant' => 'Warna: Putih • Ukuran: L',
                'print_side' => 'Cetak Depan A3 (DTF Full Color)',
                'price' => 'Rp59.000',
                'raw_price' => 59000,
                'qty' => 1,
                'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
            ],
        ];

        return view('pages.cart', compact('cartItems'));
    }

    /**
     * Display 33 Keranjang Kosong - Ciptaloka Mobile (Figma Frame 102:1361)
     */
    public function empty()
    {
        return view('pages.cart-empty');
    }
}
