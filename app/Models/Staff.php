<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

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

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
