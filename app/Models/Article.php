<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = "articles";
    protected $primaryKey = "id_article";
    protected $fillable = [
        "title",
        "writer",
        "gambar",
        "publisher",
        "published_date",
        "article",
    ];
    protected $casts = [
        'published_date' => 'date',
    ];
}
