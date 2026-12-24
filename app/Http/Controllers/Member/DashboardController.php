<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\House;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $member = Auth::user()->member()->with(['house', 'documents'])->first();

        return view('dashboard.member', [
            'member' => $member,
            'dues' => $member?->dues()->orderByDesc('month')->orderBy('type')->get() ?? collect(),
            'payments' => $member?->payments()->orderByDesc('paid_on')->orderByDesc('id')->get() ?? collect(),
            'leads' => (bool) House::ledBy(Auth::user()),
        ]);
    }
}
