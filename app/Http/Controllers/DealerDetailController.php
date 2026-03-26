<?php

namespace App\Http\Controllers;

use App\Models\Dealer;

class DealerDetailController extends Controller
{
    public function show(Dealer $dealer)
    {
        if (!$dealer->isApproved()) {
            abort(404);
        }

        $dealer->load('user');

        return view('dealer.show', compact('dealer'));
    }
}
