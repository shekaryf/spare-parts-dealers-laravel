<?php

namespace App\Http\Controllers;

use App\Models\Dealer;

class HomeController extends Controller
{
    public function index()
    {
        $approvedCount = Dealer::approved()->count();
        return view('pages.home', compact('approvedCount'));
    }
}
