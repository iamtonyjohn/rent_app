<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) request('month')) ? request('month') : date('Y-m');

        $houses = Auth::user()->houses()->orderBy('name')->get()->map(function ($house) use ($month) {
            $rows = $house->ledgerMembers()->map(fn ($m) => ['member' => $m] + $m->dueStatusForMonth($month, $house->id));

            return [
                'house' => $house,
                'rows' => $rows,
                'rent' => $house->rentFor($month),
                'collected' => (int) $house->payments()->sum('amount'),
                'collectedInMonth' => (int) $house->payments()->where('paid_on', 'like', $month . '%')->sum('amount'),
                'pending' => $rows->sum('pending'),
            ];
        });

        return view('dashboard.owner', compact('houses', 'month'));
    }
}
