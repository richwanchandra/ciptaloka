<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Inventory: auto-restock pesanan kedaluwarsa
|--------------------------------------------------------------------------
| Jalankan `php artisan schedule:work` di lokal (atau cron `schedule:run`
| di server) agar stok pesanan yang tidak dibayar kembali otomatis.
*/
Schedule::command('inventory:expire-unpaid-orders')
    ->everyMinute()
    ->withoutOverlapping();
