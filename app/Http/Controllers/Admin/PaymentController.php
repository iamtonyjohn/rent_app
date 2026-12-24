<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\House;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $houses = House::all();
        $members = Member::with(['user', 'house'])
            ->when(request('house_id'), fn($q) => $q->where('house_id', request('house_id')))
            ->get();
        $allMembers = Member::with(['user', 'house'])->get();

        $payments = Payment::with(['member.user', 'house'])
            ->when(request('house_id'), fn($q) => $q->where('house_id', request('house_id')))
            ->when(request('month'), fn($q) => $q->where('paid_on', 'like', request('month') . '%'))
            ->latest('paid_on')
            ->get();

        return view('admin.payments.index', compact('houses', 'members', 'allMembers', 'payments'));
    }

    public function store(Request $request)
    {
        Payment::record($request->validate(Payment::rules()), Auth::id());

        return back()->with('success', 'Payment recorded successfully!');
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate(Payment::rules());

        $old = $payment->toArray();
        if ((int) $data['member_id'] !== $payment->member_id) {
            $data['house_id'] = Member::findOrFail($data['member_id'])->house_id;
        }
        $payment->update($data);
        AuditLog::record($payment, 'update', $old);

        return back()->with('success', 'Payment updated.');
    }

    public function destroy(Payment $payment)
    {
        $old = $payment->toArray();
        $payment->delete(); // Soft delete
        AuditLog::record($payment, 'delete', $old);

        return back()->with('success', 'Payment deleted (soft-deleted & logged).');
    }
}
