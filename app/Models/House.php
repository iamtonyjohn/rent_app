<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class House extends Model
{
    protected $fillable = ['name', 'address', 'owner_id', 'lead_member_id'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function leadMember() { return $this->belongsTo(User::class, 'lead_member_id'); }
    public function rents() { return $this->hasMany(HouseRent::class); }
    public function members() { return $this->hasMany(Member::class); }
    public function bills() { return $this->hasMany(ElectricityBill::class); }
    public function dues() { return $this->hasMany(RentDue::class); }

    public function payments() { return $this->hasMany(Payment::class); }

    /** Members living here now, plus former members who still owe money for this house. */
    public function ledgerMembers()
    {
        $ids = $this->dues()->distinct()->pluck('member_id');

        return Member::with('user')
            ->where('house_id', $this->id)
            ->orWhereIn('id', $ids)
            ->get()
            ->filter(fn ($m) => ($m->house_id === $this->id && $m->isActive()) || $m->pendingAmount($this->id) > 0)
            ->values();
    }

    /** Lead rights need both: named as lead AND still living in the house. */
    public static function ledBy(User $user): ?self
    {
        $member = $user->member;
        if (! $member || ! $member->house_id || ! $member->isActive()) return null;

        return static::where('id', $member->house_id)->where('lead_member_id', $user->id)->first();
    }

    public function rentFor(string $month): int
    {
        $rent = $this->rents()->where('effective_from', '<=', $month)->orderByDesc('effective_from')->first();
        return (int) ($rent->rent_amount ?? 0);
    }

    public function activeMembers(string $month)
    {
        return $this->members()
            ->where('joined_on', '<=', Carbon::parse($month . '-01')->endOfMonth()->toDateString())
            ->where(function ($q) use ($month) {
                $q->whereNull('left_on')->orWhere('left_on', '>=', $month . '-01');
            });
    }

    public function fixedSharesFor(string $month): array
    {
        $members = $this->activeMembers($month)->pluck('id');
        if ($members->isEmpty()) return [];

        $shares = \App\Models\MemberShare::whereIn('member_id', $members)
            ->where('effective_from', '<=', $month)
            ->orderBy('effective_from')
            ->get()
            ->groupBy('member_id')
            ->map(fn($g) => (int) $g->last()->fixed_amount);

        return $shares->toArray();
    }
}