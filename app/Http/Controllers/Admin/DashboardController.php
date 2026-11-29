<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\SupportTicket;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index()
    {
        // Stats
        $totalOrders   = Order::count();
        $totalRevenue  = Order::whereNotIn('status', ['cancelled', 'refunded'])->sum('total_amount');
        $totalProducts = Product::count();
        $totalUsers    = User::where('role', 'customer')->count();

        // Revenue trend (last 7 days)
        $revenueByDay = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as total')
        )
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Open support tickets
        $openTickets = SupportTicket::whereIn('status', ['submitted', 'under_review'])->count();

        // Inventory alerts
        $stockSummary = $this->stockService->summary();
        $lowStockItems = $this->stockService->lowStockItems(6);

        return view('admin.dashboard.index', compact(
            'totalOrders', 'totalRevenue', 'totalProducts', 'totalUsers',
            'recentOrders', 'ordersByStatus', 'revenueByDay', 'openTickets',
            'stockSummary', 'lowStockItems'
        ));
    }
}
