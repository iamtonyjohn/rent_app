<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')->withCount('houses')->orderBy('name')->get();

        return view('admin.owners.index', compact('owners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:15|unique:users,phone',
            'password' => 'required|string|min:6',
        ]);

        User::create($data + ['role' => 'owner']);

        return back()->with('success', 'Owner added.');
    }

    public function update(Request $request, User $owner)
    {
        abort_unless($owner->role === 'owner', 404);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:15', Rule::unique('users', 'phone')->ignore($owner->id)],
            'password' => 'nullable|string|min:6',
        ]);

        if (empty($data['password'])) unset($data['password']);
        $owner->update($data);

        return back()->with('success', 'Owner updated.');
    }

    public function destroy(User $owner)
    {
        abort_unless($owner->role === 'owner', 404);

        if ($owner->houses()->exists()) {
            return back()->withErrors('This owner still has houses. Give them to another owner or delete them first.');
        }

        $owner->delete();

        return back()->with('success', 'Owner deleted.');
    }
}
