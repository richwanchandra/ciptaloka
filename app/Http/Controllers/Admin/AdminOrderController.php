<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminOrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_recipient_name', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($sub) => $sub->where('name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($payStatus = $request->input('payment_status')) {
            $query->where('payment_status', $payStatus);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $statusCounts = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')->get()->pluck('count', 'status');

        $waitingVerifyCount = Order::where('payment_status', 'waiting_verification')->count();

        return view('admin.orders.index', compact('orders', 'statusCounts', 'waitingVerifyCount'));
    }

    public function show(Order $order)
    {
        $order->load([
            'user', 'address', 'verifier', 'items.product', 'items.variant',
            'items.deviceModel', 'items.design.deviceModel', 'statusLogs',
            'stockMovements.product', 'stockMovements.variant', 'stockMovements.deviceModel', 'stockMovements.user',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function downloadDesignFile(Order $order, OrderItem $orderItem, string $type)
    {
        abort_unless($orderItem->order_id === $order->id, 404);
        abort_unless(in_array($type, ['raw', 'preview'], true), 404);

        $path = $type === 'raw'
            ? ($orderItem->raw_file_path ?? $orderItem->design?->raw_file_path)
            : ($orderItem->preview_image_path ?? $orderItem->design?->preview_file_path ?? $orderItem->design?->metadata['uploaded_image_url'] ?? null);

        if ($path) {
            $relative = ltrim(str_replace('/storage/', '', $path), '/');
            if (Storage::disk('public')->exists($relative)) {
                $ext = pathinfo($relative, PATHINFO_EXTENSION) ?: 'png';
                return Storage::disk('public')->download(
                    $relative,
                    "{$order->order_number}-item-{$orderItem->id}-{$type}.{$ext}"
                );
            }
        }

        abort(404, 'File desain belum tersedia untuk diunduh.');
    }

    public function verifyPayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'decision' => 'required|in:approve,reject',
            'rejection_reason' => 'nullable|required_if:decision,reject|string|max:500',
        ]);

        $oldPayment = $order->payment_status;
        $order->statusLogs()->update(['is_current' => false]);
        $nextSort = ((int) $order->statusLogs()->max('sort_order')) + 1;

        if ($data['decision'] === 'approve') {
            $newOrderStatus = $order->status === 'pending_payment' ? 'in_production' : $order->status;
            $order->update([
                'payment_status' => 'paid',
                'payment_verified_by' => auth()->id(),
                'payment_verified_at' => now(),
                'payment_rejection_reason' => null,
                'status' => $newOrderStatus,
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'stage_title' => 'Pembayaran Diverifikasi Admin',
                'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
                'stage_description' => 'Bukti transfer disetujui oleh ' . (auth()->user()->name ?? 'Admin') . '. Pesanan masuk tahap produksi cetak.',
                'is_completed' => true,
                'is_current' => true,
                'completed_at' => now(),
                'sort_order' => $nextSort,
            ]);

            ActivityLog::log('payment_verified', 'Order', $order->id, ['payment_status' => $oldPayment], ['payment_status' => 'paid', 'status' => $newOrderStatus]);

            return back()->with('success', "Pembayaran #{$order->order_number} berhasil diverifikasi! Pesanan siap diproduksi & dikirim.");
        }

        $order->update([
            'payment_status' => 'rejected',
            'payment_verified_by' => auth()->id(),
            'payment_verified_at' => now(),
            'payment_rejection_reason' => $data['rejection_reason'],
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'stage_title' => 'Bukti Pembayaran Ditolak',
            'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
            'stage_description' => 'Alasan: ' . $data['rejection_reason'],
            'is_completed' => true,
            'is_current' => true,
            'completed_at' => now(),
            'sort_order' => $nextSort,
        ]);

        ActivityLog::log('payment_rejected', 'Order', $order->id, ['payment_status' => $oldPayment], ['payment_status' => 'rejected']);

        $this->orderService->cancel(
            $order->fresh(),
            'Pembayaran ditolak admin: ' . $data['rejection_reason'],
            auth()->id(),
        );

        return back()->with('error', "Bukti pembayaran #{$order->order_number} ditolak. Stok produk otomatis dikembalikan.");
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        if ($request->status === 'cancelled' && ! $order->isClosed()) {
            $reason = $request->filled('notes')
                ? $request->notes
                : 'Pesanan dibatalkan oleh admin ' . (auth()->user()->name ?? '');

            $this->orderService->cancel($order, $reason, auth()->id());

            return back()->with('success', "Pesanan #{$order->order_number} dibatalkan & stok dikembalikan otomatis.");
        }

        $fulfillmentStatuses = ['processing', 'in_production', 'printing', 'quality_check', 'shipped', 'shipping', 'delivered'];

        if (in_array($request->status, $fulfillmentStatuses, true) && $order->payment_status !== 'paid') {
            return back()->with('error', 'Pesanan tidak dapat diproses atau dikirim sebelum Admin memverifikasi bukti pembayaran pelanggan terlebih dahulu.');
        }

        $old = $order->status;
        $order->update([
            'status' => $request->status,
            'tracking_number' => $request->filled('tracking_number') ? $request->tracking_number : $order->tracking_number,
            'courier' => $request->filled('courier') ? $request->courier : $order->courier,
        ]);

        $order->statusLogs()->update(['is_current' => false]);
        $nextSort = ((int) $order->statusLogs()->max('sort_order')) + 1;

        $desc = $request->notes ?: ('Status diperbarui oleh ' . (auth()->user()->name ?? 'Admin') . " menjadi {$request->status}");
        if ($request->status === 'shipped' && $order->tracking_number) {
            $desc .= " • No. Resi ({$order->courier}): {$order->tracking_number}";
        }

        OrderStatusLog::create([
            'order_id' => $order->id,
            'stage_title' => 'Status: ' . ucfirst(str_replace('_', ' ', $request->status)),
            'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
            'stage_description' => $desc,
            'is_completed' => true,
            'is_current' => true,
            'completed_at' => now(),
            'sort_order' => $nextSort,
        ]);

        ActivityLog::log('status_changed', 'Order', $order->id,
            ['status' => $old], ['status' => $request->status, 'tracking_number' => $order->tracking_number]);

        return back()->with('success', "Status pesanan #{$order->order_number} diperbarui.");
    }
}
