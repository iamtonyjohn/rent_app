@extends('layouts.app')

@section('content')
<h3>PDF Reports</h3>

@php $forms = []; 
    if ($houses->isNotEmpty()) $forms[] = ['House-wise Report', 'reports.house', 'house_id', $houses->mapWithKeys(fn ($h) => [$h->id => 'House ' . $h->name])];
    if ($members->isNotEmpty()) $forms[] = ['Member-wise Report', 'reports.member', 'member_id', $members->sortBy('user.name')->mapWithKeys(fn ($m) => [$m->id => $m->user->name . ' (House ' . ($m->house->name ?? '-') . ')'])];
@endphp

@forelse($forms as [$title, $route, $field, $options])
    <div class="card shadow-sm p-3 mt-3">
        <h5>{{ $title }}</h5>
        <form method="GET" action="{{ route($route) }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="{{ $field }}" class="form-select" required>
                    @foreach($options as $id => $label)
                        <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="small">From</label><input type="date" name="from" class="form-control" value="{{ date('Y-m-01') }}" required></div>
            <div class="col-md-3"><label class="small">To</label><input type="date" name="to" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Download PDF</button></div>
        </form>
    </div>
@empty
    <div class="card shadow-sm p-3 mt-3">No reports are available for you yet.</div>
@endforelse
@endsection
