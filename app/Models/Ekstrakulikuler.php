<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakulikuler extends Model
{
    /** @use HasFactory<\Database\Factories\EkstrakulikulerFactory> */
    use HasFactory;
    protected $table = "ekstrakulikulers";
    protected $primaryKey = "id_ekstrakurikuler";
    protected $fillable = [
        "nama_ekskul",
        "gambar",
        "deskripsi",
    ];
}
