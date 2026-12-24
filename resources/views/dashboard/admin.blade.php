@extends('layouts.app')

@section('content')
<h3>Admin Dashboard</h3>
<p class="text-muted">Manage everything from here.</p>
<div class="row g-2 mt-2">
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Houses</h6><h4>{{ $houseCount }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Members</h6><h4>{{ $memberCount }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Collected</h6><h4>₹{{ number_format($collected) }}</h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Pending</h6><h4>₹{{ number_format($pending) }}</h4></div></div>
</div>
@endsection