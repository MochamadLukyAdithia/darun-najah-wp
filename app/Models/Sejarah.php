<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sejarah extends Model
{
    /** @use HasFactory<\Database\Factories\SejarahFactory> */
    use HasFactory;
    protected $table = "sejarahs";
    protected $primaryKey = "id_sejarah";
    protected $fillable = [
        "deskripsi",
        "gambar",
    ];
}
