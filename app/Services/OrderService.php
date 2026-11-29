<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private StockService $stockService) {}

    /**
     * Batalkan pesanan + kembalikan stok (sekali saja).
     */
    public function cancel(Order $order, string $reason, ?int $userId = null, bool $expired = false): bool
    {
        return DB::transaction(function () use ($order, $reason, $userId, $expired) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $locked) {
                return false;
            }

            if ($locked->isClosed()) {
                // Pastikan stok tetap kembali bila pembatalan lama belum sempat restock.
                $this->stockService->restoreForOrder($locked, $reason, $userId);

                return true;
            }

            $restored = $this->stockService->restoreForOrder($locked, $reason, $userId);

            $locked->update(['status' => 'cancelled']);

            $locked->statusLogs()->update(['is_current' => false]);
            $nextSort = ((int) $locked->statusLogs()->max('sort_order')) + 1;

            $title = $expired ? 'Pesanan Kedaluwarsa' : 'Pesanan Dibatalkan';

            OrderStatusLog::create([
                'order_id' => $locked->id,
                'stage_title' => $title,
                'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
                'stage_description' => $reason . ($restored ? ' Stok produk otomatis dikembalikan ke gudang.' : ''),
                'is_completed' => true,
                'is_current' => true,
                'completed_at' => now(),
                'sort_order' => $nextSort,
            ]);

            if (auth()->check()) {
                ActivityLog::log('order_cancelled', 'Order', $locked->id, ['status' => 'pending_payment'], [
                    'status' => 'cancelled',
                    'reason' => $reason,
                    'stock_restored' => $restored,
                ]);
            }

            return true;
        });
    }

    /**
     * Batalkan semua pesanan pending yang melewati batas pembayaran.
     *
     * @return array{cancelled:int, restored:int, checked:int}
     */
    public function expireOverdueOrders(int $limit = 200): array
    {
        $orders = Order::query()
            ->where('status', 'pending_payment')
            ->where('payment_status', 'pending')
            ->whereNotNull('va_expired_at')
            ->where('va_expired_at', '<', now())
            ->whereNotNull('stock_deducted_at')
            ->whereNull('stock_restored_at')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $cancelled = 0;
        $restored = 0;

        foreach ($orders as $order) {
            if ($this->cancel($order, 'Batas waktu pembayaran (VA) telah berakhir.', null, true)) {
                $cancelled++;
                $order->refresh();
                if ($order->stock_restored_at !== null) {
                    $restored++;
                }
            }
        }

        return [
            'cancelled' => $cancelled,
            'restored' => $restored,
            'checked' => $orders->count(),
        ];
    }
}
