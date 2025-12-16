<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengasuh extends Model
{
    /** @use HasFactory<\Database\Factories\PengasuhFactory> */
    use HasFactory;
    protected $table = "pengasuhs";
    protected $primaryKey = "id_pengasuh";
    protected $fillable = [
        "nama_lengkap",
        "gambar",
        "jabatan",
    ];  
}
