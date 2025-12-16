<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lembaga extends Model
{
    /** @use HasFactory<\Database\Factories\LembagaFactory> */
    use HasFactory;
    protected $table = "lembagas";
    protected $primaryKey = "id_lembaga";
    protected $fillable = [
        "gambar",
        "kategori",
    ];
}
    