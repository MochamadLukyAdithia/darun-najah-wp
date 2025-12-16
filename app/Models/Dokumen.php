<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = "dokumens";
    protected $primaryKey = "id";
    protected $fillable = [
        'judul', 'file_path', 'kategori',
    ];
}
