@php
    $user = auth()->user();
    $links = [['Dashboard', route($user->role . '.dashboard')]];

    if ($user->role === 'admin') {
        array_push($links,
            ['Owners', route('admin.owners.index')],
            ['Houses & Rent', route('admin.houses.index')],
            ['Members', route('admin.members.index')],
            ['Monthly Dues', route('admin.dues.index')],
            ['Payments', route('admin.payments.index')]);
    } elseif ($user->role === 'member') {
        array_push($links,
            ['My Profile', route('member.dashboard') . '#profile'],
            ['My Payments', route('member.dashboard') . '#payments']);
        if (\App\Models\House::ledBy($user)) $links[] = ['Collect Rent (Lead)', route('member.lead.index')];
    }
    $links[] = ['Reports (PDF)', route('reports.index')];
@endphp
<p class="small text-secondary mb-1">{{ $user->name }} ({{ ucfirst($user->role) }})</p>
<hr>
@foreach($links as [$label, $url])
    <a href="{{ $url }}" class="{{ url()->current() === $url ? 'active' : '' }}">{{ $label }}</a>
@endforeach
<hr>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-danger btn-sm w-100">Logout</button>
</form>
