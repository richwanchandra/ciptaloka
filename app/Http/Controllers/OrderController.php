<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display 49 Cek Status Order (Figma Frame 102:3767)
     */
    public function check()
    {
        return view('pages.order-check');
    }

    /**
     * Display 50 Status & Pelacakan Pesanan (Figma Frame 102:3967)
     */
    public function tracking($id = 'CPT-2026-001')
    {
        $dbOrder = Order::where('order_number', $id)->with(['items', 'statusLogs'])->first();

        if ($dbOrder && $dbOrder->statusLogs->isNotEmpty()) {
            $timeline = $dbOrder->statusLogs->map(fn ($log) => [
                'title' => $log->stage_title,
                'time' => $log->stage_time_text,
                'desc' => $log->stage_description,
                'done' => $log->is_completed,
                'current' => $log->is_current,
            ])->toArray();
        } else {
            $timeline = [
                [
                    'title' => 'Pesanan Berhasil Dibuat',
                    'time' => '24 Nov 2026, 09:30 WIB',
                    'desc' => 'Pesanan terdaftar di sistem Ciptaloka.',
                    'done' => true,
                ],
                [
                    'title' => 'Pembayaran Diverifikasi',
                    'time' => '24 Nov 2026, 09:35 WIB',
                    'desc' => 'Virtual Account BCA otomatis diverifikasi lunas.',
                    'done' => true,
                ],
                [
                    'title' => 'Masuk Antrean Cetak & Sablon DTF',
                    'time' => '24 Nov 2026, 10:15 WIB',
                    'desc' => 'File cetak 300 DPI masuk ke mesin produksi digital printing.',
                    'done' => true,
                    'current' => true,
                ],
                [
                    'title' => 'Quality Control (Pemeriksaan Kualitas)',
                    'time' => 'Estimasi Hari Ini, 14:00 WIB',
                    'desc' => 'Pemeriksaan akurasi warna dan ketahanan jahitan.',
                    'done' => false,
                ],
                [
                    'title' => 'Pengemasan & Serah Terima Kurir',
                    'time' => 'Estimasi Besok, 09:00 WIB',
                    'desc' => 'Dipacking rapi dan diserahkan ke JNE.',
                    'done' => false,
                ],
            ];
        }

        return view('pages.order-tracking', compact('id', 'timeline'));
    }
}
