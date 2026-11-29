<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function check(Request $request)
    {
        if ($request->filled('order_number')) {
            $order = Order::where('order_number', strtoupper(trim((string) $request->input('order_number'))))->first();
            if (! $order) {
                return back()->withErrors(['order_number' => 'Nomor pesanan tidak ditemukan di database.'])->withInput();
            }
            return redirect()->route('order.tracking', ['id' => $order->order_number]);
        }

        $latestOrder = Order::latest()->first();
        return view('pages.order-check', compact('latestOrder'));
    }

    public function tracking($id = null)
    {
        $order = $id
            ? Order::where('order_number', $id)->with(['items.design', 'address', 'statusLogs'])->first()
            : Order::with(['items.design', 'address', 'statusLogs'])->latest()->first();

        abort_unless($order, 404, 'Pesanan tidak ditemukan.');

        $timeline = $order->statusLogs->map(fn ($log) => [
            'title' => $log->stage_title,
            'time' => $log->stage_time_text ?? $log->created_at?->format('d M Y, H:i') . ' WIB',
            'desc' => $log->stage_description,
            'done' => (bool) $log->is_completed,
            'current' => (bool) $log->is_current,
        ])->toArray();

        $firstItem = $order->items->first();
        $statusLabels = [
            'pending_payment' => 'Menunggu Pembayaran',
            'processing' => 'Pembayaran Terverifikasi',
            'in_production' => 'Sedang Diproduksi',
            'quality_check' => 'Quality Control',
            'shipped' => 'Dalam Pengiriman',
            'delivered' => 'Pesanan Tiba',
            'cancelled' => 'Dibatalkan',
        ];

        return view('pages.order-tracking', [
            'id' => $order->order_number,
            'order' => $order,
            'firstItem' => $firstItem,
            'statusLabel' => $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)),
            'timeline' => $timeline,
        ]);
    }
}
