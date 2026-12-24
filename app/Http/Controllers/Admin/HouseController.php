<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\House;
use App\Models\HouseRent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class HouseController extends Controller
{
    public function index()
    {
        $houses = House::with(['owner', 'rents', 'members.user'])->latest()->get();
        $owners = User::where('role', 'owner')->get();
        return view('admin.houses.index', compact('houses', 'owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'owner')],
            'rent_amount' => 'required|integer|min:1',
            'effective_from' => 'required|date_format:Y-m',
        ]);

        $house = House::create([
            'name' => $request->name,
            'address' => $request->address,
            'owner_id' => $request->owner_id,
        ]);

        HouseRent::create([
            'house_id' => $house->id,
            'rent_amount' => $request->rent_amount,
            'effective_from' => $request->effective_from,
            'changed_by' => Auth::id(),
            'note' => 'Initial rent',
        ]);

        return back()->with('success', 'House added with rent!');
    }

    public function updateRent(Request $request, House $house)
    {
        $request->validate([
            'rent_amount' => 'required|integer|min:1',
            'effective_from' => 'required|date_format:Y-m',
        ]);

        HouseRent::updateOrCreate(
            ['house_id' => $house->id, 'effective_from' => $request->effective_from],
            ['rent_amount' => $request->rent_amount, 'changed_by' => Auth::id(), 'note' => $request->note]
        );

        return back()->with('success', 'Rent updated for ' . $request->effective_from);
    }

    public function update(Request $request, House $house)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'owner')],
            // Only someone living in this house can lead it
            'lead_member_id' => ['nullable', Rule::exists('members', 'user_id')->where('house_id', $house->id)],
        ]);

        $old = $house->toArray();
        $house->update($data);
        AuditLog::record($house, 'update', $old);

        return back()->with('success', 'House updated.');
    }

    public function destroy(House $house)
    {
        if ($house->members()->exists() || $house->dues()->exists() || $house->payments()->withTrashed()->exists()) {
            return back()->withErrors('This house has members or money records, so it cannot be deleted.');
        }

        $old = $house->toArray();
        $house->delete();
        AuditLog::record($house, 'delete', $old);

        return back()->with('success', 'House deleted.');
    }

    public function updateRentEntry(Request $request, HouseRent $rent)
    {
        $data = $request->validate([
            'rent_amount' => 'required|integer|min:1',
            'effective_from' => ['required', 'date_format:Y-m',
                Rule::unique('house_rents')->where('house_id', $rent->house_id)->ignore($rent->id)],
            'note' => 'nullable|string|max:255',
        ]);

        $old = $rent->toArray();
        $rent->update($data + ['changed_by' => Auth::id()]);
        AuditLog::record($rent, 'update', $old);

        return back()->with('success', 'Rent entry updated. Dues already generated are not changed.');
    }

    public function destroyRent(HouseRent $rent)
    {
        if (HouseRent::where('house_id', $rent->house_id)->count() <= 1) {
            return back()->withErrors('A house needs at least one rent entry.');
        }

        $old = $rent->toArray();
        $rent->delete();
        AuditLog::record($rent, 'delete', $old);

        return back()->with('success', 'Rent entry deleted. Dues already generated are not changed.');
    }
}
