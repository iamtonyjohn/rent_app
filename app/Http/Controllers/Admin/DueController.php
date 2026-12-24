<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectricityBill;
use App\Models\House;
use App\Models\Member;
use App\Models\MemberShare;
use App\Models\RentDue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DueController extends Controller
{
    public function index()
    {
        $houses = House::all();
        $month = request('month', date('Y-m'));
        $selectedHouse = request('house_id');
        
        $dues = RentDue::with(['member.user', 'house'])
            ->when($selectedHouse, fn($q) => $q->where('house_id', $selectedHouse))
            ->where('month', $month)
            ->orderBy('house_id')
            ->get();

        $bills = ElectricityBill::with('house')
            ->when($selectedHouse, fn($q) => $q->where('house_id', $selectedHouse))
            ->where('month', $month)->get();
        $members = Member::with(['user', 'house'])->get()->filter->isActive();
        $shares = MemberShare::with(['member.user', 'member.house'])->orderByDesc('effective_from')->get();

        return view('admin.dues.index', compact('houses', 'dues', 'month', 'selectedHouse', 'bills', 'members', 'shares'));
    }

    public function generateRent(Request $request)
    {
        $request->validate([
            'house_id' => 'required|exists:houses,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $house = House::findOrFail($request->house_id);
        $month = $request->month;

        $rent = $house->rentFor($month);
        if ($rent <= 0) return back()->withErrors('No rent set for ' . $month);

        $fixed = $house->fixedSharesFor($month);
        $others = $house->activeMembers($month)->whereNotIn('id', array_keys($fixed))->get()->values();

        $rest = $rent - array_sum($fixed);
        if ($rest < 0 || ($others->isEmpty() && $rest > 0)) {
            return back()->withErrors('Check fixed shares and active members');
        }

        $dues = $fixed;
        foreach ($others as $i => $m) {
            $dues[$m->id] = intdiv($rest, $others->count()) + ($i < $rest % $others->count() ? 1 : 0);
        }

        foreach ($dues as $memberId => $amount) {
            RentDue::firstOrCreate(
                ['member_id' => $memberId, 'month' => $month, 'type' => 'rent'],
                ['house_id' => $house->id, 'amount_due' => $amount]
            );
        }

        return back()->with('success', 'Rent dues generated for ' . $month);
    }

    public function saveElectricity(Request $request)
    {
        $request->validate([
            'house_id' => 'required|exists:houses,id',
            'month' => 'required|date_format:Y-m',
            'amount' => 'required|numeric|min:1',
            'units' => 'nullable|integer|min:0',
        ]);

        $house = House::findOrFail($request->house_id);
        $month = $request->month;

        if (! $house->activeMembers($month)->exists()) return back()->withErrors('No active members in this house');

        $bill = ElectricityBill::updateOrCreate(
            ['house_id' => $house->id, 'month' => $month],
            ['amount' => $request->amount, 'units' => $request->units, 'entered_by' => Auth::id()]
        );
        $this->splitBill($bill);

        return back()->with('success', 'Electricity bill saved and split for ' . $month);
    }

    private function splitBill(ElectricityBill $bill): void
    {
        $members = $bill->house->activeMembers($bill->month)->get()->values();
        $total = (int) round($bill->amount);
        $count = $members->count();

        RentDue::where(['house_id' => $bill->house_id, 'month' => $bill->month, 'type' => 'electricity'])->delete();

        foreach ($members as $i => $m) {
            RentDue::updateOrCreate(
                ['member_id' => $m->id, 'month' => $bill->month, 'type' => 'electricity'],
                ['house_id' => $bill->house_id, 'amount_due' => intdiv($total, $count) + ($i < $total % $count ? 1 : 0)]
            );
        }
    }

    public function update(Request $request, RentDue $due)
    {
        $data = $request->validate(['amount_due' => 'required|integer|min:0']);

        $old = $due->toArray();
        $due->update($data);
        AuditLog::record($due, 'update', $old);

        return back()->with('success', 'Due updated.');
    }

    public function destroy(RentDue $due)
    {
        $old = $due->toArray();
        $due->delete();
        AuditLog::record($due, 'delete', $old);

        return back()->with('success', 'Due deleted.');
    }

    public function updateBill(Request $request, ElectricityBill $bill)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'units' => 'nullable|integer|min:0',
        ]);

        if (! $bill->house->activeMembers($bill->month)->exists()) {
            return back()->withErrors('No active members in this house for that month');
        }

        $old = $bill->toArray();
        $bill->update($data + ['entered_by' => Auth::id()]);
        $this->splitBill($bill);
        AuditLog::record($bill, 'update', $old);

        return back()->with('success', 'Bill updated and split again.');
    }

    public function destroyBill(ElectricityBill $bill)
    {
        $old = $bill->toArray();
        RentDue::where(['house_id' => $bill->house_id, 'month' => $bill->month, 'type' => 'electricity'])->delete();
        $bill->delete();
        AuditLog::record($bill, 'delete', $old);

        return back()->with('success', 'Bill and its member dues deleted.');
    }

    public function destroyShare(MemberShare $share)
    {
        $old = $share->toArray();
        $share->delete();
        AuditLog::record($share, 'delete', $old);

        return back()->with('success', 'Fixed share deleted.');
    }

    public function saveShare(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'fixed_amount' => 'required|integer|min:1',
            'effective_from' => 'required|date_format:Y-m',
        ]);

        MemberShare::updateOrCreate(
            ['member_id' => $request->member_id, 'effective_from' => $request->effective_from],
            ['fixed_amount' => $request->fixed_amount]
        );

        return back()->with('success', 'Fixed share saved');
    }
}