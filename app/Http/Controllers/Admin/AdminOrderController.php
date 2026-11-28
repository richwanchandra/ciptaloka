<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($sub) => $sub->where('name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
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

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.design.deviceModel', 'statusLogs']);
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

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $old = $order->status;
        $order->update(['status' => $request->status]);

        $order->statusLogs()->update(['is_current' => false]);
        $nextSort = ((int) $order->statusLogs()->max('sort_order')) + 1;

        OrderStatusLog::create([
            'order_id'          => $order->id,
            'stage_title'       => 'Status: ' . ucfirst(str_replace('_', ' ', $request->status)),
            'stage_time_text'   => now()->format('d M Y, H:i') . ' WIB',
            'stage_description' => $request->notes ?: ('Status diperbarui oleh ' . (auth()->user()->name ?? 'Admin') . " dari {$old} ke {$request->status}"),
            'is_completed'      => true,
            'is_current'        => true,
            'completed_at'      => now(),
            'sort_order'        => $nextSort,
        ]);

        ActivityLog::log('status_changed', 'Order', $order->id,
            ['status' => $old], ['status' => $request->status]);

        return back()->with('success', "Status pesanan #{$order->order_number} diperbarui.");
    }
}
