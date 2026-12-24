@extends('layouts.app')

@section('content')
<h3>Monthly Dues & Electricity</h3>


<div class="card shadow-sm p-3 mt-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="small">Month</label>
            <input type="month" name="month" class="form-control" value="{{ $month }}">
        </div>
        <div class="col-md-4">
            <label class="small">House</label>
            <select name="house_id" class="form-select">
                <option value="">All Houses</option>
                @foreach($houses as $h)
                    <option value="{{ $h->id }}" {{ $selectedHouse == $h->id ? 'selected' : '' }}>House {{ $h->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <h6>Generate Rent Dues</h6>
            <form method="POST" action="{{ route('admin.dues.generate') }}" class="row g-2 mt-1">
                @csrf
                <div class="col-6">
                    <select name="house_id" class="form-select" required>
                        <option value="">Select House</option>
                        @foreach($houses as $h)
                            <option value="{{ $h->id }}">House {{ $h->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <input type="month" name="month" class="form-control" value="{{ $month }}" required>
                </div>
                <div class="col-2">
                    <button class="btn btn-success w-100">Go</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <h6>Add Electricity Bill (Equal Split)</h6>
            <form method="POST" action="{{ route('admin.dues.electricity') }}" class="row g-2 mt-1">
                @csrf
                <div class="col-4">
                    <select name="house_id" class="form-select" required>
                        <option value="">House</option>
                        @foreach($houses as $h)
                            <option value="{{ $h->id }}">House {{ $h->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3">
                    <input type="month" name="month" class="form-control" value="{{ $month }}" required>
                </div>
                <div class="col-3">
                    <input type="number" name="amount" class="form-control" placeholder="Bill ₹" required>
                </div>
                <div class="col-2">
                    <button class="btn btn-warning w-100">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm p-3">
    <h5>Dues for {{ $month }}</h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>House</th>
                    <th>Member</th>
                    <th>Type</th>
                    <th>Amount Due</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dues as $d)
                <tr>
                    <td>House {{ $d->house->name ?? '-' }}</td>
                    <td>{{ $d->member->user->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $d->type === 'rent' ? 'primary' : 'warning text-dark' }}">{{ ucfirst($d->type) }}</span></td>
                    <td>₹{{ number_format($d->amount_due) }}</td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editDue{{ $d->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.dues.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Delete this due?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="editDue{{ $d->id }}">
                    <td colspan="5" class="bg-light">
                        <form method="POST" action="{{ route('admin.dues.update', $d) }}" class="d-flex gap-2">
                            @csrf @method('PUT')
                            <input type="number" name="amount_due" class="form-control" value="{{ $d->amount_due }}" min="0" required>
                            <button class="btn btn-success">Save</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No dues for this month yet. Click Generate.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm p-3 mt-4">
    <h5>Electricity Bills for {{ $month }}</h5>
    @forelse($bills as $bill)
        <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
            <strong>House {{ $bill->house->name }}</strong>
            <form method="POST" action="{{ route('admin.bills.update', $bill) }}" class="d-flex gap-2">
                @csrf @method('PUT')
                <input type="number" step="0.01" min="1" name="amount" class="form-control form-control-sm" value="{{ $bill->amount }}" required>
                <input type="number" min="0" name="units" class="form-control form-control-sm" value="{{ $bill->units }}" placeholder="Units">
                <button class="btn btn-sm btn-outline-primary">Save</button>
            </form>
            <form method="POST" action="{{ route('admin.bills.destroy', $bill) }}" onsubmit="return confirm('Delete this bill and the member dues made from it?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    @empty
        <p class="text-muted mb-0">No bills for this month.</p>
    @endforelse
</div>

<div class="card shadow-sm p-3 mt-4">
    <h5>Fixed Shares</h5>
    <p class="small text-muted">A member with a fixed share pays that amount; the rest of the rent is split among the others. Saving the same member and month again changes it.</p>
    <form method="POST" action="{{ route('admin.dues.share') }}" class="row g-2">
        @csrf
        <div class="col-md-5">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->user->name }} (House {{ $m->house->name ?? '-' }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="fixed_amount" class="form-control" placeholder="Fixed ₹" min="1" required></div>
        <div class="col-md-3"><input type="month" name="effective_from" class="form-control" value="{{ $month }}" required></div>
        <div class="col-md-1"><button class="btn btn-success w-100">Save</button></div>
    </form>
    @foreach($shares as $share)
        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
            <span>{{ $share->member->user->name }}: ₹{{ number_format($share->fixed_amount) }} from {{ $share->effective_from }}</span>
            <form method="POST" action="{{ route('admin.shares.destroy', $share) }}" onsubmit="return confirm('Delete this fixed share?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
