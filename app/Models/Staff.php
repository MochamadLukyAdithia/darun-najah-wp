<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $fillable = [
        'fullname',
        'picture',
        'position_id',
    ];

    public function position()
    {
        return $this->belongsTo(StaffPosition::class);
    }
}
