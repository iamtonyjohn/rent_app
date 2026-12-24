@extends('layouts.app')

@section('content')
<h3>Payments & Pending Balance</h3>


<!-- Filter -->
<div class="card shadow-sm p-3 mt-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="small">House</label>
            <select name="house_id" class="form-select">
                <option value="">All Houses</option>
                @foreach($houses as $h)
                    <option value="{{ $h->id }}" {{ request('house_id') == $h->id ? 'selected' : '' }}>House {{ $h->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="small">Month</label>
            <input type="month" name="month" class="form-control" value="{{ request('month') }}">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<!-- Record Payment -->
<div class="card shadow-sm p-3 mb-4">
    <h6>Record Payment (Full or Partial)</h6>
    <form method="POST" action="{{ route('admin.payments.store') }}" class="row g-2 mt-1">
        @csrf
        <div class="col-md-4">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">
                        {{ $m->user->name ?? '-' }} (House {{ $m->house->name ?? '-' }}) - Pending: ₹{{ number_format($m->pendingAmount()) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="amount" class="form-control" placeholder="Amount ₹" required>
        </div>
        <div class="col-md-2">
            <input type="date" name="paid_on" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-md-2">
            <select name="mode" class="form-select">
                <option value="cash">Cash</option>
                <option value="upi">UPI</option>
                <option value="bank">Bank</option>
                <option value="cheque">Cheque</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Save Payment</button>
        </div>
        <div class="col-12">
            <input type="text" name="note" class="form-control" placeholder="Note (optional)">
        </div>
    </form>
</div>

<!-- Member Status Table -->
<div class="card shadow-sm p-3 mb-4">
    <h5>Member Pending Status</h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Member</th>
                    <th>House</th>
                    <th>Total Due</th>
                    <th>Total Paid</th>
                    <th>Pending</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $m)
                @php
                    $due = $m->totalDue();
                    $paid = $m->totalPaid();
                    $pending = $m->pendingAmount();
                    $status = $pending <= 0 ? 'Paid' : ($paid > 0 ? 'Partial' : 'Unpaid');
                    $badge = $status === 'Paid' ? 'success' : ($status === 'Partial' ? 'warning text-dark' : 'danger');
                @endphp
                <tr>
                    <td>{{ $m->user->name ?? '-' }}</td>
                    <td>House {{ $m->house->name ?? '-' }}</td>
                    <td>₹{{ number_format($due) }}</td>
                    <td>₹{{ number_format($paid) }}</td>
                    <td>₹{{ number_format($pending) }}</td>
                    <td><span class="badge bg-{{ $badge }}">{{ $status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Payment History -->
<div class="card shadow-sm p-3">
    <h5>Payment History</h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Member</th>
                    <th>House</th>
                    <th>Amount</th>
                    <th>Mode</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $p->paid_on }}</td>
                    <td>{{ $p->member->user->name ?? '-' }}</td>
                    <td>House {{ $p->house->name ?? '-' }}</td>
                    <td>₹{{ number_format($p->amount) }}</td>
                    <td>{{ strtoupper($p->mode) }}</td>
                    <td>{{ $p->note ?? '-' }}</td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editPay{{ $p->id }}">Edit</button>
                        <form class="d-inline" method="POST" action="{{ route('admin.payments.destroy', $p) }}" onsubmit="return confirm('Delete this payment?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="editPay{{ $p->id }}">
                    <td colspan="7" class="bg-light">
                        <form method="POST" action="{{ route('admin.payments.update', $p) }}" class="row g-2">
                            @csrf @method('PUT')
                            <div class="col-md-3">
                                <select name="member_id" class="form-select" required>
                                    @foreach($allMembers as $m)
                                        <option value="{{ $m->id }}" @selected($m->id === $p->member_id)>{{ $m->user->name }} (House {{ $m->house->name ?? '-' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2"><input type="number" name="amount" class="form-control" value="{{ $p->amount }}" min="1" required></div>
                            <div class="col-md-2"><input type="date" name="paid_on" class="form-control" value="{{ $p->paid_on }}" required></div>
                            <div class="col-md-1">
                                <select name="mode" class="form-select">
                                    @foreach(\App\Models\Payment::MODES as $mode)
                                        <option value="{{ $mode }}" @selected($mode === $p->mode)>{{ strtoupper($mode) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3"><input type="text" name="note" class="form-control" value="{{ $p->note }}" placeholder="Note"></div>
                            <div class="col-md-1"><button class="btn btn-success w-100">Save</button></div>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection