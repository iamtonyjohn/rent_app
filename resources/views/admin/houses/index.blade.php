@extends('layouts.app')

@section('content')
<h3>Houses & Rent</h3>


<!-- Add House Form -->
<div class="card shadow-sm p-3 mt-3 mb-4">
    <h5>Add New House</h5>
    <form method="POST" action="{{ route('admin.houses.store') }}" class="row g-2 mt-1">
        @csrf
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="House Name (e.g. A)" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="address" class="form-control" placeholder="Address (optional)">
        </div>
        <div class="col-md-2">
            <select name="owner_id" class="form-select" required>
                <option value="">Select Owner</option>
                @foreach($owners as $owner)
                    <option value="{{ $owner->id }}">{{ $owner->name }} ({{ $owner->phone }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="rent_amount" class="form-control" placeholder="Rent ₹" required>
        </div>
        <div class="col-md-2">
            <input type="month" name="effective_from" class="form-control" value="{{ date('Y-m') }}" required>
        </div>
        <div class="col-12 mt-2">
            <button class="btn btn-primary">Save House</button>
        </div>
    </form>
</div>

<!-- House List -->
@foreach($houses as $house)
<div class="card shadow-sm p-3 mb-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">House {{ $house->name }}</h5>
            <small class="text-muted">Owner: {{ $house->owner->name ?? '-' }} | Lead: {{ $house->members->firstWhere('user_id', $house->lead_member_id)?->user->name ?? 'Not set' }} | {{ $house->address }}</small>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editHouse{{ $house->id }}">Edit</button>
            <button class="btn btn-sm btn-outline-success" data-bs-toggle="collapse" data-bs-target="#rentForm{{ $house->id }}">Rent</button>
            <form method="POST" action="{{ route('admin.houses.destroy', $house) }}" onsubmit="return confirm('Delete this house?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="mt-2">
        <strong>Current Rent:</strong>
        @php
            $current = $house->rents->where('effective_from', '<=', date('Y-m'))->sortByDesc('effective_from')->first();
        @endphp
        ₹{{ number_format($current->rent_amount ?? 0) }}
        <small class="text-muted">(from {{ $current->effective_from ?? 'N/A' }})</small>
    </div>

    <div class="collapse mt-3" id="editHouse{{ $house->id }}">
        <form method="POST" action="{{ route('admin.houses.update', $house) }}" class="row g-2">
            @csrf @method('PUT')
            <div class="col-md-2"><label class="small">Name</label><input type="text" name="name" class="form-control" value="{{ $house->name }}" required></div>
            <div class="col-md-3"><label class="small">Address</label><input type="text" name="address" class="form-control" value="{{ $house->address }}"></div>
            <div class="col-md-3"><label class="small">Owner</label>
                <select name="owner_id" class="form-select" required>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" @selected($owner->id === $house->owner_id)>{{ $owner->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="small">Lead member</label>
                <select name="lead_member_id" class="form-select">
                    <option value="">Not set</option>
                    @foreach($house->members->filter->isActive() as $m)
                        <option value="{{ $m->user_id }}" @selected($m->user_id === $house->lead_member_id)>{{ $m->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success w-100">Save</button></div>
        </form>
    </div>

    <div class="collapse mt-3" id="rentForm{{ $house->id }}">
        <form method="POST" action="{{ route('admin.houses.rent', $house) }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="number" name="rent_amount" class="form-control" placeholder="New Rent ₹" min="1" required></div>
            <div class="col-md-3"><input type="month" name="effective_from" class="form-control" required></div>
            <div class="col-md-4"><input type="text" name="note" class="form-control" placeholder="Note (optional)"></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add change</button></div>
        </form>

        <h6 class="mt-3">Rent history</h6>
        @foreach($house->rents->sortByDesc('effective_from') as $rent)
            <div class="d-flex gap-2 mb-2 align-items-start">
                <form method="POST" action="{{ route('admin.rents.update', $rent) }}" class="row g-2 flex-grow-1">
                    @csrf @method('PUT')
                    <div class="col-4 col-md-3"><input type="number" name="rent_amount" class="form-control form-control-sm" value="{{ $rent->rent_amount }}" min="1" required></div>
                    <div class="col-5 col-md-3"><input type="month" name="effective_from" class="form-control form-control-sm" value="{{ $rent->effective_from }}" required></div>
                    <div class="col-md-4"><input type="text" name="note" class="form-control form-control-sm" value="{{ $rent->note }}" placeholder="Note"></div>
                    <div class="col-3 col-md-2"><button class="btn btn-sm btn-outline-primary w-100">Save</button></div>
                </form>
                <form method="POST" action="{{ route('admin.rents.destroy', $rent) }}" onsubmit="return confirm('Delete this rent entry?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
