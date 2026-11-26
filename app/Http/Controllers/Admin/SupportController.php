<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('issue_title', 'like', "%{$search}%");
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $tickets = $query->latest()->paginate(20)->withQueryString();
        return view('admin.support.index', compact('tickets'));
    }

    public function show(SupportTicket $supportTicket)
    {
        $supportTicket->load(['user', 'order']);
        return view('admin.support.show', compact('supportTicket'));
    }

    public function updateStatus(Request $request, SupportTicket $supportTicket)
    {
        $request->validate([
            'status'           => 'required|in:submitted,under_review,approved_return,rejected,resolved',
            'resolution_notes' => 'nullable|string|max:1000',
        ]);

        $old = $supportTicket->status;
        $supportTicket->update([
            'status'           => $request->status,
            'resolution_notes' => $request->filled('resolution_notes')
                ? $request->resolution_notes
                : $supportTicket->resolution_notes,
        ]);

        ActivityLog::log('status_changed', 'SupportTicket', $supportTicket->id,
            ['status' => $old], ['status' => $request->status]);

        return back()->with('success', 'Status tiket diperbarui.');
    }
}
