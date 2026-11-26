<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display 08 Menunggu Pembayaran & Pengiriman (Figma Frame 102:3338)
     */
    public function pending()
    {
        return view('pages.payment-pending');
    }

    /**
     * Display 11 Pembayaran Berhasil (Figma Frame 167:6769)
     */
    public function success()
    {
        return view('pages.payment-success');
    }

    /**
     * Display 12 Pembayaran Gagal (Figma Frame 167:6782)
     */
    public function failed()
    {
        return view('pages.payment-failed');
    }

    /**
     * Display 47 Konfirmasi Pembayaran & Pengiriman (Figma Frame 102:3562)
     */
    public function confirm()
    {
        return view('pages.payment-confirm');
    }
}
