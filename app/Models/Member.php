<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Member extends Model
{
    protected $fillable = [
        'user_id', 'house_id', 'job_details', 'emergency_name',
        'emergency_phone', 'aadhaar_last4', 'advance_amount',
        'joined_on', 'left_on',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function documents()
    {
        return $this->hasMany(MemberDocument::class);
    }

    public function shares()
    {
        return $this->hasMany(MemberShare::class);
    }

    public function dues()
    {
        return $this->hasMany(RentDue::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // $houseId limits the figures to one house (used for owner and lead views).

    public function totalDue(?int $houseId = null): int
    {
        return (int) $this->dues()->when($houseId, fn ($q) => $q->where('house_id', $houseId))->sum('amount_due');
    }

    public function totalPaid(?int $houseId = null): int
    {
        return (int) $this->payments()->when($houseId, fn ($q) => $q->where('house_id', $houseId))->sum('amount');
    }

    public function pendingAmount(?int $houseId = null): int
    {
        return $this->totalDue($houseId) - $this->totalPaid($houseId);
    }

    /** Payments are applied to the oldest dues first. */
    public function dueStatusForMonth(string $month, ?int $houseId = null): array
    {
        $scope = fn ($q) => $q->when($houseId, fn ($q) => $q->where('house_id', $houseId));

        $due = (int) $scope($this->dues())->where('month', $month)->sum('amount_due');
        $dueTillMonth = (int) $scope($this->dues())->where('month', '<=', $month)->sum('amount_due');
        $pending = max(0, $dueTillMonth - $this->totalPaid($houseId));

        $paidInMonth = (int) $scope($this->payments())
            ->where('paid_on', '>=', $month . '-01')
            ->where('paid_on', '<=', Carbon::parse($month . '-01')->endOfMonth()->toDateString())
            ->sum('amount');

        $status = match (true) {
            $dueTillMonth === 0 => 'No dues',
            $pending === 0 => 'Paid',
            $pending < $due || $paidInMonth > 0 => 'Partial',
            default => 'Unpaid',
        };

        return ['due' => $due, 'pending' => $pending, 'paid_in_month' => $paidInMonth, 'status' => $status];
    }

    public function isActive(): bool
    {
        return ! $this->left_on || $this->left_on >= date('Y-m-d');
    }
}
