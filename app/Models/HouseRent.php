<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseRent extends Model
{
    protected $fillable = ['house_id', 'rent_amount', 'effective_from', 'changed_by', 'note'];

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}