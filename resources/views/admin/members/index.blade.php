@extends('layouts.app')

@section('content')
    <h3>Members</h3>



    <!-- Add Member Form -->
    <div class="card shadow-sm p-3 mt-3 mb-4">
        <h5>Add New Member</h5>
        <form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data" class="row g-2 mt-1">
            @csrf
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="phone" class="form-control" placeholder="Phone (10 digits)" required>
            </div>
            <div class="col-md-4">
                <input type="password" name="password" class="form-control" placeholder="Login Password" required>
            </div>

            <div class="col-md-4">
                <select name="house_id" class="form-select" required>
                    <option value="">Select House</option>
                    @foreach($houses as $house)
                        <option value="{{ $house->id }}">House {{ $house->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="job_details" class="form-control" placeholder="Job Details">
            </div>
            <div class="col-md-4">
                <input type="number" name="advance_amount" class="form-control" placeholder="Advance Amount ₹ (optional)">
            </div>

            <div class="col-md-4">
                <input type="text" name="emergency_name" class="form-control" placeholder="Emergency Contact Name">
            </div>
            <div class="col-md-4">
                <input type="text" name="emergency_phone" class="form-control" placeholder="Emergency Phone">
            </div>
            <div class="col-md-4">
                <input type="text" name="aadhaar_last4" class="form-control" placeholder="Aadhaar Last 4 Digits"
                    maxlength="4" required>
            </div>

            <div class="col-md-4">
                <label class="small text-muted">Joined Date</label>
                <input type="date" name="joined_on" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
                <label class="small text-muted">Upload Masked Aadhaar</label>
                <input type="file" name="aadhaar_file" class="form-control" accept=".pdf,.jpg,.png">
            </div>
            <div class="col-md-4">
                <label class="small text-muted">Upload Job Letter</label>
                <input type="file" name="job_letter_file" class="form-control" accept=".pdf,.jpg,.png">
            </div>

            <div class="col-12 mt-3">
                <button class="btn btn-primary">Save Member</button>
            </div>
        </form>
    </div>

    <!-- Members List -->
    <div class="card shadow-sm p-3">
        <h5>All Members</h5>
        <div class="table-responsive mt-2">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>House</th>
                        <th>Job</th>
                        <th>Advance</th>
                        <th>Docs</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $m)
                        <tr>
                            <td>{{ $m->user->name ?? '-' }} @unless($m->isActive())<span class="badge bg-secondary">Left {{ $m->left_on }}</span>@endunless</td>
                            <td>{{ $m->user->phone ?? '-' }}</td>
                            <td>House {{ $m->house->name ?? '-' }}</td>
                            <td>{{ $m->job_details ?? '-' }}</td>
                            <td>₹{{ number_format($m->advance_amount) }}</td>
                            <td>
                                @foreach(['aadhaar' => 'Aadhaar', 'job_letter' => 'Job Letter'] as $type => $label)
                                    @if($m->documents->where('type', $type)->count())
                                        <a href="{{ route('documents.view', [$m->id, $type]) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary me-1">View {{ $label }}</a>
                                        <a href="{{ route('documents.download', [$m->id, $type]) }}"
                                            class="btn btn-sm btn-outline-secondary me-2">Download {{ $label }}</a>
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editMember{{ $m->id }}">Edit</button>
                                <form method="POST" action="{{ route('admin.members.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Delete this member and their login?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <tr class="collapse" id="editMember{{ $m->id }}">
                            <td colspan="7" class="bg-light">
                                <form method="POST" action="{{ route('admin.members.update', $m) }}" enctype="multipart/form-data" class="row g-2">
                                    @csrf @method('PUT')
                                    <div class="col-md-3"><label class="small">Name</label><input type="text" name="name" class="form-control" value="{{ $m->user->name }}" required></div>
                                    <div class="col-md-3"><label class="small">Phone</label><input type="text" name="phone" class="form-control" value="{{ $m->user->phone }}" required></div>
                                    <div class="col-md-3"><label class="small">New password</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep" autocomplete="new-password"></div>
                                    <div class="col-md-3"><label class="small">House</label>
                                        <select name="house_id" class="form-select" required>
                                            <option value="">Select House</option>
                                            @foreach($houses as $house)
                                                <option value="{{ $house->id }}" @selected($house->id === $m->house_id)>House {{ $house->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3"><label class="small">Job details</label><input type="text" name="job_details" class="form-control" value="{{ $m->job_details }}"></div>
                                    <div class="col-md-3"><label class="small">Advance ₹</label><input type="number" name="advance_amount" class="form-control" value="{{ $m->advance_amount }}" min="0"></div>
                                    <div class="col-md-3"><label class="small">Emergency name</label><input type="text" name="emergency_name" class="form-control" value="{{ $m->emergency_name }}"></div>
                                    <div class="col-md-3"><label class="small">Emergency phone</label><input type="text" name="emergency_phone" class="form-control" value="{{ $m->emergency_phone }}"></div>
                                    <div class="col-md-2"><label class="small">Aadhaar last 4</label><input type="text" name="aadhaar_last4" class="form-control" value="{{ $m->aadhaar_last4 }}" maxlength="4" required></div>
                                    <div class="col-md-2"><label class="small">Joined on</label><input type="date" name="joined_on" class="form-control" value="{{ $m->joined_on }}" required></div>
                                    <div class="col-md-2"><label class="small">Left on</label><input type="date" name="left_on" class="form-control" value="{{ $m->left_on }}"></div>
                                    <div class="col-md-3"><label class="small">Replace Aadhaar</label><input type="file" name="aadhaar_file" class="form-control" accept=".pdf,.jpg,.png"></div>
                                    <div class="col-md-3"><label class="small">Replace job letter</label><input type="file" name="job_letter_file" class="form-control" accept=".pdf,.jpg,.png"></div>
                                    <div class="col-12"><button class="btn btn-success">Save changes</button></div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection