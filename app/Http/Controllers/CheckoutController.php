<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Display 06 Input Alamat (Figma Frame 102:4605)
     */
    public function address()
    {
        $dbAddresses = Address::all();
        if ($dbAddresses->isNotEmpty()) {
            $addresses = $dbAddresses->map(fn ($addr) => [
                'id' => $addr->id,
                'is_primary' => $addr->is_primary,
                'name' => $addr->recipient_name,
                'phone' => $addr->phone,
                'address' => $addr->full_address . ', ' . $addr->city . ' ' . $addr->postal_code,
            ])->toArray();
        } else {
            $addresses = [
                [
                    'id' => 1,
                    'is_primary' => true,
                    'name' => 'Budi Santoso (Rumah Utama)',
                    'phone' => '+62 812-3456-7890',
                    'address' => 'Jl. Sukajadi No. 128, Pasteur, Kec. Sukajadi, Kota Bandung, Jawa Barat 40162',
                ],
            ];
        }

        return view('pages.checkout-address', compact('addresses'));
    }

    /**
     * Display 07 Pengiriman (Figma Frame 102:4361)
     */
    public function shipping()
    {
        $shippingOptions = [
            [
                'courier' => 'JNE',
                'service' => 'JNE Reguler',
                'etd' => '1 - 2 Hari Kerja',
                'price' => 'Rp15.000',
                'raw_price' => 15000,
                'selected' => true,
                'badge' => 'Rekomendasi',
            ],
            [
                'courier' => 'SiCepat',
                'service' => 'SiCepat BEST (Next Day)',
                'etd' => 'Besok Sampai',
                'price' => 'Rp22.000',
                'raw_price' => 22000,
                'selected' => false,
                'badge' => 'Kilat',
            ],
            [
                'courier' => 'J&T',
                'service' => 'J&T Express EZ',
                'etd' => '2 - 3 Hari Kerja',
                'price' => 'Rp16.000',
                'raw_price' => 16000,
                'selected' => false,
                'badge' => '',
            ],
        ];

        return view('pages.checkout-shipping', compact('shippingOptions'));
    }

    /**
     * Display 08 Metode Pembayaran (Figma Frame 102:2052)
     */
    public function payment()
    {
        return view('pages.checkout-payment');
    }

    /**
     * Display 10 Ringkasan Pesanan (Figma Frame 102:4605)
     */
    public function summary()
    {
        return view('pages.checkout-summary');
    }
}
