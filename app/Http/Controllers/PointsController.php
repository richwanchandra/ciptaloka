<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PointsController extends Controller
{
    /**
     * Display 08 Dapat Poin (Figma Frame 102:927)
     */
    public function index()
    {
        return view('pages.points', [
            'points' => 2450,
            'rupiahValue' => 'Rp24.500',
        ]);
    }
}
