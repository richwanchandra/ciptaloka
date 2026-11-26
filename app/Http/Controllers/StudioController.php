<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudioController extends Controller
{
    /**
     * Display 04 Studio Desain - Ciptaloka Mobile (Figma Frame 102:1557)
     */
    public function index($product = 'kaos-redmango')
    {
        return view('pages.studio', [
            'productName' => 'Kaos O-Neck RedMango',
            'productSpec' => 'Putih · L · Cotton Combed 30s Reaktif',
            'printArea' => 'Area Cetak A3 (32 x 48 cm)',
        ]);
    }

    /**
     * Display 13 Pratinjau & Simpan Desain (Figma Frame 167:6796)
     */
    public function preview()
    {
        return view('pages.studio-preview');
    }
}
