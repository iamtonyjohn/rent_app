@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h3 class="mb-0">Owner Dashboard</h3>
    <form method="GET" class="d-flex gap-2">
        <input type="month" name="month" class="form-control" value="{{ $month }}">
        <button class="btn btn-primary">Show</button>
    </form>
</div>

<div class="row g-2 mt-2">
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>My Houses</h6><h4>{{ $houses->count() }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Collected in {{ $month }}</h6><h4>₹{{ number_format($houses->sum('collectedInMonth')) }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Collected</h6><h4 class="text-success">₹{{ number_format($houses->sum('collected')) }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Pending up to {{ $month }}</h6><h4 class="text-danger">₹{{ number_format($houses->sum('pending')) }}</h4></div></div>
</div>

@forelse($houses as $item)
    <div class="card shadow-sm p-3 mt-3">
        <h5>House {{ $item['house']->name }}</h5>
        <p class="small text-muted mb-2">Rent ₹{{ number_format($item['rent']) }} · Total collected ₹{{ number_format($item['collected']) }} · Pending ₹{{ number_format($item['pending']) }}</p>
        <p class="mb-2">
            @foreach(['Paid', 'Partial', 'Unpaid'] as $status)
                <span class="me-3">@include('partials.status', ['status' => $status]) {{ $item['rows']->where('status', $status)->count() }}</span>
            @endforeach
        </p>
        @include('partials.status-table', ['rows' => $item['rows']])
    </div>
@empty
    <div class="card shadow-sm p-3 mt-3">No houses are assigned to you yet.</div>
@endforelse
@endsection
