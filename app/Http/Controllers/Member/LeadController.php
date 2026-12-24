<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    private function house(): House
    {
        $house = House::ledBy(Auth::user());
        abort_unless($house, 403, 'Only the lead member of a house can open this page.');

        return $house;
    }

    public function index()
    {
        $house = $this->house();
        $month = date('Y-m');
        $rows = $house->ledgerMembers()->map(fn ($m) => ['member' => $m] + $m->dueStatusForMonth($month, $house->id));
        $payments = $house->payments()->with(['member.user', 'collector'])->latest('paid_on')->latest('id')->get();

        return view('member.house', compact('house', 'month', 'rows', 'payments'));
    }

    public function store(Request $request)
    {
        $house = $this->house();
        $data = $request->validate(Payment::rules());

        // Current residents of the lead's own house only
        $member = $house->members()->find($data['member_id']);
        abort_unless($member, 403, 'You can record payments for your own house only.');

        Payment::record($data, Auth::id());

        return back()->with('success', 'Payment recorded.');
    }
}
