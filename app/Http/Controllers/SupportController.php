<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    /**
     * Display 75 Komplain & Retur (Figma Frame 102:1076)
     */
    public function complaint()
    {
        return view('pages.support-complaint');
    }

    /**
     * Display 15 Pengajuan Komplain & Refund (Figma Frame 167:6824)
     */
    public function createComplaint()
    {
        return view('pages.support-complaint-create');
    }

    /**
     * Display 38 Status Pengajuan Retur (Figma Frame 102:282)
     */
    public function returnStatus($ticket = 'TKT-2026-992')
    {
        $dbTicket = SupportTicket::where('ticket_number', $ticket)->first();

        return view('pages.support-return-status', compact('ticket', 'dbTicket'));
    }

    /**
     * Display 76 Hubungi Kami (Figma Frame 102:3087)
     */
    public function contact()
    {
        return view('pages.support-contact');
    }
}
