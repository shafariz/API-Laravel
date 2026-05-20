<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Novel extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'genre',
        'tahun'
    ];
}