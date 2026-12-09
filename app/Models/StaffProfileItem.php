<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffProfileItem extends Model
{
    protected $guarded = [];

    public function staffMember()
    {
        return $this->belongsTo(StaffMember::class);
    }
}
