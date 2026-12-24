@extends('reports.layout')

@section('content')
<h1>{{ $member->user->name }}: Rent Statement</h1>
<div class="muted">{{ $member->user->phone }} · House {{ $member->house->name ?? '-' }} · Period: {{ $from }} to {{ $to }}</div>

<h2>Summary</h2>
<table>
    <tr><th>Opening balance</th><th>Dues</th><th>Paid</th><th>Closing balance</th><th>Advance (deposit)</th></tr>
    <tr><td>₹{{ number_format($data['opening']) }}</td><td>₹{{ number_format($data['dueTotal']) }}</td><td>₹{{ number_format($data['paidTotal']) }}</td><td>₹{{ number_format($data['closing']) }}</td><td>₹{{ number_format($member->advance_amount) }}</td></tr>
</table>

<h2>Dues</h2>
<table>
    <thead><tr><th>Month</th><th>House</th><th>Type</th><th class="r">Amount</th></tr></thead>
    <tbody>
        @forelse($data['dues'] as $d)
            <tr><td>{{ $d->month }}</td><td>{{ $d->house->name ?? '-' }}</td><td>{{ ucfirst($d->type) }}</td><td class="r">₹{{ number_format($d->amount_due) }}</td></tr>
        @empty
            <tr><td colspan="4">No dues.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Payments</h2>
<table>
    <thead><tr><th>Date</th><th>Mode</th><th>Note</th><th class="r">Amount</th></tr></thead>
    <tbody>
        @forelse($data['payments'] as $p)
            <tr><td>{{ $p->paid_on }}</td><td>{{ strtoupper($p->mode) }}</td><td>{{ $p->note }}</td><td class="r">₹{{ number_format($p->amount) }}</td></tr>
        @empty
            <tr><td colspan="4">No payments.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
