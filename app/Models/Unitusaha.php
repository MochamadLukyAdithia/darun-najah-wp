<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unitusaha extends Model
{
    /** @use HasFactory<\Database\Factories\UnitusahaFactory> */
    use HasFactory;
    protected $table = "unitusahas";
    protected $primaryKey = "id_unit_usaha";
    protected $fillable = [
        "nama_unit",
        "deskripsi",
        "gambar",
    ];
}
