<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\SupportTicket;
use App\Services\CustomerSessionService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct(
        private CustomerSessionService $customerSession,
        private OrderService $orderService,
    ) {}

    public function dashboard()
    {
        // Pengunjung yang belum masuk melihat portal registrasi pelanggan,
        // bukan isi dashboard akun (data pribadi & menu transaksi).
        if (! auth()->check()) {
            return view('pages.auth-register');
        }

        $dbUser = $this->customerSession->activeUser();
        $ordersCount = $dbUser ? Order::where('user_id', $dbUser->id)->count() : Order::count();
        $unreadNotif = Order::whereIn('payment_status', ['waiting_verification', 'paid', 'rejected'])->count();

        $user = [
            'name' => $dbUser?->name ?? 'Budi Santoso',
            'email' => $dbUser?->email ?? 'budi@ciptaloka.com',
            'avatar' => strtoupper(substr($dbUser?->name ?? 'B', 0, 1)),
            'points' => (int) ($dbUser?->loyalty_points ?? 0),
            'points_value' => 'Rp' . number_format(($dbUser?->loyalty_points ?? 0) * 10, 0, ',', '.'),
            'tier' => ($dbUser?->loyalty_points ?? 0) >= 2000 ? 'Silver Member' : 'Member Ciptaloka',
            'orders_count' => $ordersCount,
            'notif_count' => $unreadNotif,
            'is_authenticated' => auth()->check(),
        ];

        return view('pages.account-dashboard', compact('user'));
    }

    public function orders(Request $request)
    {
        $status = $request->query('status', 'semua');
        $dbUser = $this->customerSession->activeUser();

        $query = Order::with(['items.design', 'address'])->latest();
        if ($dbUser) {
            $query->where('user_id', $dbUser->id);
        }

        $dbOrders = $query->get();

        $statusLabels = [
            'pending_payment' => 'Menunggu Bayar',
            'processing' => 'Terverifikasi',
            'in_production' => 'Dalam Produksi',
            'quality_check' => 'Quality Control',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $paymentLabels = [
            'pending' => 'Belum Upload Bukti',
            'waiting_verification' => 'Menunggu Verifikasi Admin',
            'paid' => 'Pembayaran Terverifikasi',
            'rejected' => 'Bukti Ditolak',
            'failed' => 'Pembayaran Gagal',
        ];

        $orders = $dbOrders->map(function ($ord) use ($statusLabels, $paymentLabels) {
            $item = $ord->items->first();
            $tabKey = match ($ord->status) {
                'pending_payment' => 'menunggu',
                'processing', 'in_production', 'quality_check', 'shipped' => 'diproses',
                'delivered' => 'selesai',
                default => 'semua',
            };

            return [
                'id' => $ord->order_number,
                'date' => $ord->created_at->format('d M Y, H:i'),
                'raw_status' => $ord->status,
                'tab_key' => $tabKey,
                'status' => $statusLabels[$ord->status] ?? ucfirst(str_replace('_', ' ', $ord->status)),
                'payment_status' => $ord->payment_status,
                'payment_label' => $paymentLabels[$ord->payment_status] ?? $ord->payment_status,
                'status_color' => in_array($ord->status, ['delivered'], true) ? 'success' : 'warning',
                'product' => $item?->product_name ?? 'Produk Custom Ciptaloka',
                'qty' => $ord->items->sum('quantity') ?: 1,
                'total' => $ord->formatted_total,
                'image' => $item?->preview_image_path
                    ? '/storage/' . ltrim($item->preview_image_path, '/')
                    : ($item?->image_url ?: 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80'),
                'tracking_number' => $ord->tracking_number,
                'address_summary' => $ord->formatted_shipping_address,
                'can_cancel' => $ord->isAwaitingPayment(),
            ];
        })->toArray();

        return view('pages.account-orders', compact('orders', 'status'));
    }

    public function cancelOrder(Request $request, Order $order)
    {
        $user = $this->customerSession->activeUser();

        abort_unless($user && (int) $order->user_id === (int) $user->id, 403);

        if (! $order->isAwaitingPayment()) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan karena sudah diproses atau dibayar.');
        }

        $this->orderService->cancel($order, 'Dibatalkan oleh pelanggan sebelum pembayaran.', auth()->id());

        return redirect()->route('account.orders')
            ->with('success', "Pesanan #{$order->order_number} dibatalkan. Stok produk otomatis dikembalikan.");
    }

    public function notifications()
    {
        $dbUser = $this->customerSession->activeUser();

        $orderLogs = OrderStatusLog::with('order')
            ->whereHas('order', fn ($q) => $dbUser ? $q->where('user_id', $dbUser->id) : $q)
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn ($log) => [
                'title' => ($log->order?->order_number ? "#{$log->order->order_number} · " : '') . $log->stage_title,
                'desc' => $log->stage_description,
                'body' => $log->stage_description,
                'time' => $log->stage_time_text ?? $log->created_at?->diffForHumans(),
                'unread' => (bool) $log->is_current,
                'type' => 'order',
                'url' => $log->order ? route('order.tracking', ['id' => $log->order->order_number]) : null,
            ]);

        $ticketNotifs = SupportTicket::when($dbUser, fn ($q) => $q->where('user_id', $dbUser->id))
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn ($t) => [
                'title' => "Tiket #{$t->ticket_number} · " . ucfirst(str_replace('_', ' ', $t->status)),
                'desc' => $t->resolution_notes ?: $t->issue_title,
                'body' => $t->resolution_notes ?: $t->issue_title,
                'time' => $t->updated_at?->diffForHumans(),
                'unread' => $t->status === 'under_review',
                'type' => 'support',
                'url' => route('support.return.status', ['ticket' => $t->ticket_number]),
            ]);

        $notifications = $orderLogs->concat($ticketNotifs)->values()->toArray();

        return view('pages.notifications', compact('notifications'));
    }
}
