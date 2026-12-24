<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberShare extends Model
{
    protected $fillable = ['member_id', 'fixed_amount', 'effective_from'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}