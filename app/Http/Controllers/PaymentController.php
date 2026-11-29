<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Services\CustomerSessionService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private CustomerSessionService $customerSession) {}

    public function pending(Request $request)
    {
        $order = $this->resolveOrder($request);

        return view('pages.payment-pending', compact('order'));
    }

    public function uploadProof(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $data = $request->validate([
            'payment_sender_bank' => 'required|string|max:60',
            'payment_sender_name' => 'required|string|max:120',
            'payment_transfer_amount' => 'required|integer|min:1000',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $path = $request->file('payment_proof')->store('payments/proofs', 'public');

        $order->update([
            'payment_status' => 'waiting_verification',
            'payment_proof_path' => $path,
            'payment_sender_bank' => $data['payment_sender_bank'],
            'payment_sender_name' => $data['payment_sender_name'],
            'payment_transfer_amount' => $data['payment_transfer_amount'],
            'payment_rejection_reason' => null,
        ]);

        $order->statusLogs()->update(['is_current' => false]);
        $nextSort = ((int) $order->statusLogs()->max('sort_order')) + 1;

        OrderStatusLog::create([
            'order_id' => $order->id,
            'stage_title' => 'Bukti Pembayaran Diunggah',
            'stage_time_text' => now()->format('d M Y, H:i') . ' WIB',
            'stage_description' => "Bukti transfer dari {$data['payment_sender_bank']} a.n {$data['payment_sender_name']} menunggu verifikasi Admin.",
            'is_completed' => true,
            'is_current' => true,
            'sort_order' => $nextSort,
        ]);

        session(['latest_order_number' => $order->order_number]);

        return redirect()->route('payment.pending', ['order' => $order->order_number])
            ->with('success', 'Bukti pembayaran berhasil diunggah! Admin akan memverifikasi pesanan Anda sebelum pengiriman.');
    }

    public function success(Request $request)
    {
        $order = $this->resolveOrder($request);
        return view('pages.payment-success', compact('order'));
    }

    public function failed(Request $request)
    {
        $order = $this->resolveOrder($request);
        return view('pages.payment-failed', compact('order'));
    }

    public function confirm(Request $request)
    {
        $order = $this->resolveOrder($request);
        $user = $this->customerSession->activeUser();
        $pendingOrders = $user
            ? Order::where('user_id', $user->id)->whereIn('payment_status', ['pending', 'waiting_verification', 'rejected'])->latest()->get()
            : Order::whereIn('payment_status', ['pending', 'waiting_verification', 'rejected'])->latest()->get();

        return view('pages.payment-confirm', compact('order', 'pendingOrders'));
    }

    public function storeConfirm(Request $request)
    {
        $data = $request->validate([
            'order_number' => 'required|string|exists:orders,order_number',
            'payment_sender_bank' => 'required|string|max:60',
            'payment_sender_name' => 'required|string|max:120',
            'payment_transfer_amount' => 'required|integer|min:1000',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        return $this->uploadProof($request, $data['order_number']);
    }

    private function resolveOrder(Request $request): ?Order
    {
        $orderNumber = $request->query('order') ?: session('latest_order_number');
        if ($orderNumber) {
            $found = Order::with(['items', 'address'])->where('order_number', $orderNumber)->first();
            if ($found) {
                return $found;
            }
        }

        $user = $this->customerSession->activeUser();
        if ($user) {
            $userOrder = Order::with(['items', 'address'])->where('user_id', $user->id)->latest()->first();
            if ($userOrder) {
                return $userOrder;
            }
        }

        return Order::with(['items', 'address'])->latest()->first();
    }
}
