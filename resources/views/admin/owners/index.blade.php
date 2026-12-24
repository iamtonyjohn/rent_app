@extends('layouts.app')

@section('content')
<h3>Owners</h3>

<div class="card shadow-sm p-3 mt-3 mb-4">
    <h5>Add Owner</h5>
    <form method="POST" action="{{ route('admin.owners.store') }}" class="row g-2">
        @csrf
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="col-md-3"><input type="text" name="phone" class="form-control" placeholder="Phone" required></div>
        <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Login password (min 6)" autocomplete="new-password" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
    </form>
</div>

@foreach($owners as $owner)
<div class="card shadow-sm p-3 mb-2">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div><strong>{{ $owner->name }}</strong> <span class="text-muted">{{ $owner->phone }} · {{ $owner->houses_count }} house(s)</span></div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editOwner{{ $owner->id }}">Edit</button>
            <form method="POST" action="{{ route('admin.owners.destroy', $owner) }}" onsubmit="return confirm('Delete this owner?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>
    <div class="collapse mt-3" id="editOwner{{ $owner->id }}">
        <form method="POST" action="{{ route('admin.owners.update', $owner) }}" class="row g-2">
            @csrf @method('PUT')
            <div class="col-md-4"><input type="text" name="name" class="form-control" value="{{ $owner->name }}" required></div>
            <div class="col-md-3"><input type="text" name="phone" class="form-control" value="{{ $owner->phone }}" required></div>
            <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="New password (blank = keep)" autocomplete="new-password"></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Save</button></div>
        </form>
    </div>
</div>
@endforeach
@endsection
