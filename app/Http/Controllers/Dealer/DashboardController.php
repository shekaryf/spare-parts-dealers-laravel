<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $dealer = auth()->user()->dealer;

        return view('dealer.dashboard', compact('dealer'));
    }
}
