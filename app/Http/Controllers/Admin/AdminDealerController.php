<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;

class AdminDealerController extends Controller
{
    public function index()
    {
        return view('admin.dealers');
    }

    public function approve(Dealer $dealer)
    {
        $dealer->update(['status' => 'approved']);

        return back()->with('success', 'نمایندگی با موفقیت تأیید شد.');
    }

    public function reject(Dealer $dealer)
    {
        $dealer->update(['status' => 'rejected']);

        return back()->with('success', 'نمایندگی رد شد.');
    }

    public function destroy(Dealer $dealer)
    {
        $dealer->user->delete();
        $dealer->delete();

        return back()->with('success', 'نمایندگی حذف شد.');
    }
}
