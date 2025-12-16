<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    /** @use HasFactory<\Database\Factories\StatistikFactory> */
    use HasFactory;
    protected $table = "statistiks";
    protected $primaryKey = "id_statistik";
    protected $fillable = [
        "santri_putra",
        "santri_putri",
        "lembaga_pendidikan",
        "pengajar",
        "ekstra_kurikuler",
        "unit_usaha",
    ];
}
