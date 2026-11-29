<?php

namespace App\Http\Controllers;

use App\Services\CustomerSessionService;

class PointsController extends Controller
{
    public function __construct(private CustomerSessionService $customerSession) {}

    public function index()
    {
        $user = $this->customerSession->activeUser();
        $points = (int) ($user?->loyalty_points ?? 0);
        $rupiahValue = 'Rp' . number_format($points * 10, 0, ',', '.');
        $redemptions = $user
            ? $user->orders()->where('points_redeemed', '>', 0)->latest()->limit(5)->get()
            : collect();

        return view('pages.points', compact('points', 'rupiahValue', 'redemptions', 'user'));
    }
}
