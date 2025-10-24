<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffPosition extends Model
{
    use HasFactory;

    protected $table = 'staff_positions';

    protected $fillable = [
        'name',
    ];

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
}
