<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\SupportTicket;
use App\Services\CustomerSessionService;
use App\Services\StockService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Force https:// scheme in production so all generated URLs (forms, redirects,
        // assets) match the scheme Railway serves the site on. Without this, route()
        // returns http:// which triggers mixed-content blocks in the browser.
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        View::composer(['components.navbar', 'components.layouts.app', 'layouts.app'], function ($view) {
            try {
                $svc = app(CustomerSessionService::class);
                $user = $svc->activeUser();
                $cart = $svc->activeCart();
                $count = $cart ? (int) $cart->items()->sum('quantity') : 0;
                $initial = strtoupper(substr($user?->name ?? 'U', 0, 1));
                $view->with([
                    'navCartCount' => $count,
                    'navUserInitial' => $initial,
                ]);
            } catch (\Throwable) {
                $view->with(['navCartCount' => 0, 'navUserInitial' => 'U']);
            }
        });

        View::composer('layouts.admin', function ($view) {
            try {
                $stockSummary = app(StockService::class)->summary();

                $view->with('adminCounts', [
                    'all_orders' => Order::count(),
                    'waiting_verification' => Order::where('payment_status', 'waiting_verification')->count(),
                    'in_production' => Order::where('status', 'in_production')->count(),
                    'shipped' => Order::where('status', 'shipped')->count(),
                    'open_tickets' => SupportTicket::whereIn('status', ['submitted', 'under_review'])->count(),
                    'low_stock' => $stockSummary['low'] + $stockSummary['out'],
                    'out_of_stock' => $stockSummary['out'],
                ]);
            } catch (\Throwable) {
                $view->with('adminCounts', [
                    'all_orders' => 0,
                    'waiting_verification' => 0,
                    'in_production' => 0,
                    'shipped' => 0,
                    'open_tickets' => 0,
                    'low_stock' => 0,
                    'out_of_stock' => 0,
                ]);
            }
        });
    }
}
