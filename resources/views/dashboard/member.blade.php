@extends('layouts.app')

@section('content')
<h3>Member Dashboard</h3>

@if(! $member)
    <div class="card p-3 shadow-sm mt-3">Your member profile is not set up yet. Please contact the admin.</div>
@else
    @php $balance = $dues->sum('amount_due') - $payments->sum('amount'); @endphp

    <div class="row g-2">
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Pending</h6><h4 class="text-danger">₹{{ number_format(max(0, $balance)) }}</h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Paid</h6><h4 class="text-success">₹{{ number_format($payments->sum('amount')) }}</h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Extra paid (credit)</h6><h4>₹{{ number_format(max(0, -$balance)) }}</h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Advance (deposit)</h6><h4>₹{{ number_format($member->advance_amount) }}</h4></div></div>
    </div>

    @if($leads)
        <a href="{{ route('member.lead.index') }}" class="btn btn-success mt-3">Collect rent for my house</a>
    @endif

    <div class="card p-3 shadow-sm mt-3" id="profile">
        <h5>My Profile</h5>
        <dl class="row mb-0">
            @foreach([
                'Name' => auth()->user()->name,
                'Phone' => auth()->user()->phone,
                'House' => $member->house ? 'House ' . $member->house->name : '-',
                'Job' => $member->job_details,
                'Emergency contact' => trim($member->emergency_name . ' ' . $member->emergency_phone),
                'Aadhaar' => $member->aadhaar_last4 ? 'XXXX XXXX ' . $member->aadhaar_last4 : null,
                'Joined on' => $member->joined_on,
            ] as $label => $value)
                <dt class="col-sm-3">{{ $label }}</dt><dd class="col-sm-9">{{ $value ?: '-' }}</dd>
            @endforeach
        </dl>
        @foreach($member->documents as $doc)
            <div><a href="{{ route('documents.view', [$member->id, $doc->type]) }}" target="_blank">View my {{ str_replace('_', ' ', $doc->type) }}</a></div>
        @endforeach
    </div>

    <div class="card p-3 shadow-sm mt-3">
        <h5>My Dues</h5>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light"><tr><th>Month</th><th>Type</th><th>Amount</th></tr></thead>
                <tbody>
                    @forelse($dues as $d)
                        <tr><td>{{ $d->month }}</td><td>{{ ucfirst($d->type) }}</td><td>₹{{ number_format($d->amount_due) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">No dues yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3 shadow-sm mt-3" id="payments">
        <h5>Payment History</h5>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light"><tr><th>Date</th><th>Amount</th><th>Mode</th><th>Note</th></tr></thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr><td>{{ $p->paid_on }}</td><td>₹{{ number_format($p->amount) }}</td><td>{{ strtoupper($p->mode) }}</td><td>{{ $p->note ?? '-' }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
