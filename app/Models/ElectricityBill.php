<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElectricityBill extends Model
{
    protected $fillable = ['house_id', 'month', 'amount', 'units', 'bill_file', 'entered_by'];

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}