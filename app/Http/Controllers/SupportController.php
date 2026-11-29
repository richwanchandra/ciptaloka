<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SupportTicket;
use App\Services\CustomerSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function __construct(private CustomerSessionService $customerSession) {}

    public function complaint()
    {
        $user = $this->customerSession->activeUser();
        $tickets = SupportTicket::with('order')
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('pages.support-complaint', compact('tickets'));
    }

    public function createComplaint(Request $request)
    {
        $user = $this->customerSession->activeUser();
        $orders = Order::when($user, fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get(['id', 'order_number']);
        $preselectedOrder = $request->query('order', $orders->first()?->order_number ?? 'CPT-2026-001');

        return view('pages.support-complaint-create', compact('orders', 'preselectedOrder'));
    }

    public function storeComplaint(Request $request)
    {
        $data = $request->validate([
            'order_number' => 'required|string|exists:orders,order_number',
            'issue_type' => 'required|in:print_defect,wrong_size,damaged_packaging,other',
            'description' => 'required|string|max:1500',
            'photo_evidence' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $user = $this->customerSession->activeUser();
        $order = Order::where('order_number', $data['order_number'])->first();

        $evidencePath = $request->hasFile('photo_evidence')
            ? '/storage/' . $request->file('photo_evidence')->store('support-evidences', 'public')
            : null;

        $titles = [
            'print_defect' => 'Hasil Sablon Salah / Cacat Cetak',
            'wrong_size' => 'Salah Ukuran / Salah Warna',
            'damaged_packaging' => 'Barang Rusak / Jahitan Lepas',
            'other' => 'Kendala Lainnya',
        ];

        $ticket = SupportTicket::create([
            'ticket_number' => 'TKT-' . now()->format('Y') . '-' . strtoupper(Str::random(4)),
            'user_id' => $user?->id ?? $order?->user_id,
            'order_id' => $order?->id,
            'issue_type' => $data['issue_type'],
            'issue_title' => $titles[$data['issue_type']] ?? 'Komplain Pesanan',
            'description' => $data['description'],
            'photo_evidence_url' => $evidencePath,
            'status' => 'submitted',
            'resolution_notes' => 'Pengajuan komplain diterima dan menunggu tinjauan tim QA.',
        ]);

        return redirect()->route('support.return.status', ['ticket' => $ticket->ticket_number])
            ->with('success', "Tiket komplain #{$ticket->ticket_number} berhasil dibuat!");
    }

    public function returnStatus($ticket = 'TKT-2026-992')
    {
        $dbTicket = SupportTicket::with(['order', 'user'])->where('ticket_number', $ticket)->first()
            ?? SupportTicket::with(['order', 'user'])->latest()->first();

        abort_unless($dbTicket, 404);

        return view('pages.support-return-status', [
            'ticket' => $dbTicket->ticket_number,
            'dbTicket' => $dbTicket,
        ]);
    }

    public function contact()
    {
        return view('pages.support-contact');
    }
}
