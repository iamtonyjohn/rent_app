<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\House;
use App\Models\Member;
use App\Models\MemberDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with(['user', 'house', 'documents'])->latest()->get();
        $houses = House::all();
        return view('admin.members.index', compact('members', 'houses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:15|unique:users,phone',
            'password' => 'required|string|min:4',
            'house_id' => 'required|exists:houses,id',
            'job_details' => 'nullable|string|max:255',
            'emergency_name' => 'nullable|string|max:120',
            'emergency_phone' => 'nullable|string|max:15',
            'aadhaar_last4' => 'required|digits:4',
            'advance_amount' => 'nullable|integer|min:0',
            'joined_on' => 'required|date',
            'aadhaar_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'job_letter_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => $request->password,
            'role' => 'member',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'house_id' => $request->house_id,
            'job_details' => $request->job_details,
            'emergency_name' => $request->emergency_name,
            'emergency_phone' => $request->emergency_phone,
            'aadhaar_last4' => $request->aadhaar_last4,
            'advance_amount' => $request->advance_amount ?? 0,
            'joined_on' => $request->joined_on,
        ]);

        // Save files OUTSIDE public folder (storage/app/private)
        if ($request->hasFile('aadhaar_file')) {
            $path = $request->file('aadhaar_file')->store('documents/' . $member->id, 'local');
            MemberDocument::create([
                'member_id' => $member->id,
                'type' => 'aadhaar',
                'file_path' => $path,
            ]);
        }

        if ($request->hasFile('job_letter_file')) {
            $path = $request->file('job_letter_file')->store('documents/' . $member->id, 'local');
            MemberDocument::create([
                'member_id' => $member->id,
                'type' => 'job_letter',
                'file_path' => $path,
            ]);
        }

        return back()->with('success', 'Member added successfully!');
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:15', Rule::unique('users', 'phone')->ignore($member->user_id)],
            'password' => 'nullable|string|min:4',
            'house_id' => 'required|exists:houses,id',
            'job_details' => 'nullable|string|max:255',
            'emergency_name' => 'nullable|string|max:120',
            'emergency_phone' => 'nullable|string|max:15',
            'aadhaar_last4' => 'required|digits:4',
            'advance_amount' => 'nullable|integer|min:0',
            'joined_on' => 'required|date',
            'left_on' => 'nullable|date|after_or_equal:joined_on',
            'aadhaar_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'job_letter_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $moving = $member->house_id && (int) $data['house_id'] !== (int) $member->house_id;
        if ($moving && $member->pendingAmount($member->house_id) !== 0) {
            return back()->withErrors('Settle this member\'s balance for the current house before moving them.');
        }

        $old = $member->toArray();

        $member->user->fill(['name' => $data['name'], 'phone' => $data['phone']]);
        if (! empty($data['password'])) $member->user->password = $data['password'];
        $member->user->save();

        $member->update(collect($data)->except(['name', 'phone', 'password', 'aadhaar_file', 'job_letter_file'])
            ->merge(['advance_amount' => $data['advance_amount'] ?? 0])->all());

        // Someone who moved or left can no longer be lead
        if ($moving || ! $member->isActive()) {
            House::where('lead_member_id', $member->user_id)->update(['lead_member_id' => null]);
        }

        foreach (['aadhaar' => 'aadhaar_file', 'job_letter' => 'job_letter_file'] as $type => $field) {
            if (! $request->hasFile($field)) continue;

            $doc = $member->documents()->where('type', $type)->first();
            if ($doc) Storage::disk('local')->delete($doc->file_path);

            $path = $request->file($field)->store('documents/' . $member->id, 'local');
            MemberDocument::updateOrCreate(['member_id' => $member->id, 'type' => $type], ['file_path' => $path]);
        }

        AuditLog::record($member, 'update', $old);

        return back()->with('success', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        if ($member->dues()->exists() || $member->payments()->withTrashed()->exists()) {
            return back()->withErrors('This member has dues or payments. Use Edit and set "Left on" instead, so the history is kept.');
        }

        $old = $member->toArray();
        Storage::disk('local')->deleteDirectory('documents/' . $member->id);
        House::where('lead_member_id', $member->user_id)->update(['lead_member_id' => null]);
        $member->user->delete(); // member row, documents and shares cascade
        AuditLog::record($member, 'delete', $old);

        return back()->with('success', 'Member deleted.');
    }



      public function download(Member $member, string $type)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role !== 'admin' && $user->id !== $member->user_id) {
            abort(403);
        }

        $doc = $member->documents()->where('type', $type)->firstOrFail();
        return response()->download(storage_path('app/private/' . $doc->file_path));
    }

        public function viewFile(Member $member, string $type)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role !== 'admin' && $user->id !== $member->user_id) {
            abort(403);
        }

        $doc = $member->documents()->where('type', $type)->firstOrFail();
        $path = storage_path('app/private/' . $doc->file_path);

        return response()->file($path);
    }
}