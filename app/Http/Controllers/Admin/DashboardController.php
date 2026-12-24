<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\Member;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard.admin', [
            'houseCount' => House::count(),
            'memberCount' => Member::all()->filter->isActive()->count(),
            'collected' => (int) Payment::sum('amount'),
            'pending' => Member::all()->sum(fn ($m) => max(0, $m->pendingAmount())),
        ]);
    }
}
