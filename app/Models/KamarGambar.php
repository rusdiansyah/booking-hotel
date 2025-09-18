<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KamarGambar extends Model
{
    protected $fillable =[
        'kamar_id',
        'gambar',
        'utama',
    ];
}
