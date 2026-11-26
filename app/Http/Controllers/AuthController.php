<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display 53 Masuk & Autentikasi Kreator (Figma Frame 102:2935)
     */
    public function login()
    {
        return view('pages.auth-login');
    }

    /**
     * Display 54 Daftar Akun Kreator (Figma Frame 102:2698)
     */
    public function register()
    {
        return view('pages.auth-register');
    }
}
