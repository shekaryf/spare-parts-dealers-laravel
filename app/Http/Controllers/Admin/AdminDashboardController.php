<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalDealers = Dealer::count();
        $approvedDealers = Dealer::approved()->count();
        $pendingDealers = Dealer::pending()->count();
        $rejectedDealers = Dealer::rejected()->count();

        return view('admin.dashboard', compact(
            'totalDealers',
            'approvedDealers',
            'pendingDealers',
            'rejectedDealers'
        ));
    }
}
