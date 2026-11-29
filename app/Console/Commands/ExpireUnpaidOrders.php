<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'inventory:expire-unpaid-orders {--limit=200 : Maksimal pesanan yang diproses}';

    protected $description = 'Batalkan pesanan yang melewati batas pembayaran dan kembalikan stoknya otomatis';

    public function handle(OrderService $orderService): int
    {
        $result = $orderService->expireOverdueOrders((int) $this->option('limit'));

        if ($result['checked'] === 0) {
            $this->info('Tidak ada pesanan kedaluwarsa. Stok aman.');

            return self::SUCCESS;
        }

        $this->info("{$result['cancelled']} pesanan dibatalkan, {$result['restored']} pesanan stoknya dikembalikan.");

        return self::SUCCESS;
    }
}
