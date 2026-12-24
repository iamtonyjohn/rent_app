<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr><th>Member</th><th>Due this month</th><th>Pending (incl. earlier)</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['member']->user->name }}</td>
                    <td>₹{{ number_format($row['due']) }}</td>
                    <td>₹{{ number_format($row['pending']) }}</td>
                    <td>@include('partials.status', ['status' => $row['status']])</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No members.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
