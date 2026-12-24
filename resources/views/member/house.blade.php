@extends('layouts.app')

@section('content')
<h3>House {{ $house->name }}: Collect Rent</h3>
<p class="text-muted">You can record payments for your house. Ask the admin to correct a wrong entry.</p>

<div class="card shadow-sm p-3 mb-3">
    <h5>Record Payment</h5>
    <form method="POST" action="{{ route('member.lead.store') }}" class="row g-2">
        @csrf
        <div class="col-md-4">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                @foreach($rows->where('member.house_id', $house->id) as $row)
                    <option value="{{ $row['member']->id }}">{{ $row['member']->user->name }} (pending ₹{{ number_format($row['pending']) }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="amount" class="form-control" placeholder="Amount ₹" min="1" required></div>
        <div class="col-md-2"><input type="date" name="paid_on" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required></div>
        <div class="col-md-2">
            <select name="mode" class="form-select">
                @foreach(\App\Models\Payment::MODES as $mode)
                    <option value="{{ $mode }}">{{ strtoupper($mode) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-success w-100">Save Payment</button></div>
        <div class="col-12"><input type="text" name="note" class="form-control" placeholder="Note (optional)"></div>
    </form>
</div>

<div class="card shadow-sm p-3 mb-3">
    <h5>Dues for {{ $month }}</h5>
    @include('partials.status-table')
</div>

<div class="card shadow-sm p-3">
    <h5>House Payments</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Date</th><th>Member</th><th>Amount</th><th>Mode</th><th>Recorded by</th><th>Note</th></tr></thead>
            <tbody>
                @forelse($payments as $p)
                    <tr><td>{{ $p->paid_on }}</td><td>{{ $p->member->user->name }}</td><td>₹{{ number_format($p->amount) }}</td><td>{{ strtoupper($p->mode) }}</td><td>{{ $p->collector->name ?? '-' }}</td><td>{{ $p->note ?? '-' }}</td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
