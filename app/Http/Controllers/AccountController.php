<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display 09 Akun Saya & Dashboard (Figma Frame 102:533)
     */
    public function dashboard()
    {
        $dbUser = User::first();

        $user = [
            'name' => $dbUser ? $dbUser->name : 'Budi Santoso',
            'email' => $dbUser ? $dbUser->email : 'budi.santoso@ciptaloka.id',
            'avatar' => 'B',
            'points' => $dbUser ? $dbUser->loyalty_points : 2450,
            'points_value' => 'Rp' . number_format($dbUser ? $dbUser->loyalty_points * 10 : 24500, 0, ',', '.'),
            'tier' => 'Silver Creator',
            'orders_count' => Order::count() ?: 12,
        ];

        return view('pages.account-dashboard', compact('user'));
    }

    /**
     * Display 16 Pesanan Saya & Riwayat (Figma Frame 167:6810)
     */
    public function orders(Request $request)
    {
        $status = $request->query('status', 'semua');

        $dbOrders = Order::with('items')->latest()->get();

        if ($dbOrders->isNotEmpty()) {
            $orders = $dbOrders->map(function ($ord) {
                $item = $ord->items->first();
                return [
                    'id' => $ord->order_number,
                    'date' => $ord->created_at->format('d M Y'),
                    'status' => $ord->status === 'in_production' ? 'Dalam Produksi' : 'Selesai',
                    'status_color' => $ord->status === 'in_production' ? 'warning' : 'success',
                    'product' => $item ? $item->product_name : 'Kaos Custom Ciptaloka',
                    'qty' => $item ? $item->quantity : 1,
                    'total' => $ord->formatted_total,
                    'image' => $item ? $item->image_url : 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
                ];
            })->toArray();
        } else {
            $orders = [
                [
                    'id' => 'CPT-2026-001',
                    'date' => '24 Nov 2026',
                    'status' => 'Dalam Produksi',
                    'status_color' => 'warning',
                    'product' => 'Kaos O-Neck RedMango Custom',
                    'qty' => 1,
                    'total' => 'Rp55.000',
                    'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
                ],
            ];
        }

        return view('pages.account-orders', compact('orders', 'status'));
    }

    /**
     * Display 11 Notifikasi (Figma Frame 102:4605)
     */
    public function notifications()
    {
        $notifications = [
            [
                'title' => 'Pembayaran Berhasil Diverifikasi',
                'desc' => 'Pesanan #CPT-2026-001 Anda sedang masuk proses cetak sablon.',
                'body' => 'Pesanan #CPT-2026-001 Anda sedang masuk proses cetak sablon.',
                'time' => '10 menit yang lalu',
                'unread' => true,
                'type' => 'order',
            ],
            [
                'title' => 'Bonus 500 Poin Cipta Masuk!',
                'desc' => 'Selamat, kamu mendapatkan bonus poin dari review pesanan sebelumnya.',
                'body' => 'Selamat, kamu mendapatkan bonus poin dari review pesanan sebelumnya.',
                'time' => '1 hari yang lalu',
                'unread' => false,
                'type' => 'promo',
            ],
            [
                'title' => 'Flash Sale Sablon DTF Kilat',
                'desc' => 'Diskon cetak kaos satuan mulai Rp49.000 hanya akhir pekan ini.',
                'body' => 'Diskon cetak kaos satuan mulai Rp49.000 hanya akhir pekan ini.',
                'time' => '3 hari yang lalu',
                'unread' => false,
                'type' => 'promo',
            ],
        ];

        return view('pages.notifications', compact('notifications'));
    }
}
