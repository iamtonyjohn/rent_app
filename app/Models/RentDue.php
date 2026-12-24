<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentDue extends Model
{
    protected $fillable = ['member_id', 'house_id', 'month', 'type', 'amount_due'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}