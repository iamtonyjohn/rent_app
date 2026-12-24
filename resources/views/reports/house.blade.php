@extends('reports.layout')

@section('content')
<h1>House {{ $house->name }}: Rent Report</h1>
<div class="muted">{{ $house->address }} · Owner: {{ $house->owner->name ?? '-' }} · Period: {{ $from }} to {{ $to }}</div>

<h2>Member summary</h2>
<table>
    <thead><tr><th>Member</th><th class="r">Opening balance</th><th class="r">Dues</th><th class="r">Paid</th><th class="r">Closing balance</th></tr></thead>
    <tbody>
        @forelse($rows as $r)
            <tr><td>{{ $r['name'] }}</td><td class="r">₹{{ number_format($r['opening']) }}</td><td class="r">₹{{ number_format($r['dueTotal']) }}</td><td class="r">₹{{ number_format($r['paidTotal']) }}</td><td class="r">₹{{ number_format($r['closing']) }}</td></tr>
        @empty
            <tr><td colspan="5">No records.</td></tr>
        @endforelse
        <tr><th>Total</th><th class="r">₹{{ number_format($total['opening']) }}</th><th class="r">₹{{ number_format($total['dueTotal']) }}</th><th class="r">₹{{ number_format($total['paidTotal']) }}</th><th class="r">₹{{ number_format($total['closing']) }}</th></tr>
    </tbody>
</table>

<h2>Payments in this period</h2>
<table>
    <thead><tr><th>Date</th><th>Member</th><th>Mode</th><th>Note</th><th class="r">Amount</th></tr></thead>
    <tbody>
        @forelse($total['payments'] as $p)
            <tr><td>{{ $p->paid_on }}</td><td>{{ $p->member->user->name }}</td><td>{{ strtoupper($p->mode) }}</td><td>{{ $p->note }}</td><td class="r">₹{{ number_format($p->amount) }}</td></tr>
        @empty
            <tr><td colspan="5">No payments.</td></tr>
        @endforelse
    </tbody>
</table>

@if($bills->isNotEmpty())
    <h2>Electricity bills</h2>
    <table>
        <thead><tr><th>Month</th><th>Units</th><th class="r">Amount</th></tr></thead>
        <tbody>
            @foreach($bills as $b)
                <tr><td>{{ $b->month }}</td><td>{{ $b->units ?? '-' }}</td><td class="r">₹{{ number_format($b->amount, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
