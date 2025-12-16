<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory;

    protected $table = "news";
    protected $primaryKey = "id_news";

    protected $fillable = [
        "title",
        "content",
        "image",
    ];
}
