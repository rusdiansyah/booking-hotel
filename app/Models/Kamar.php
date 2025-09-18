<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = [
        'tipe_id',
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'jumlah',
        'aktif',
    ];
    public function tipe()
    {
        return $this->belongsTo(Tipe::class);
    }
    public function scopeGambarUtama()
    {
        return KamarGambar::where('kamar_id',$this->id)
        ->where('utama',1)
        ->first();
    }
    public function gambar()
    {
        return $this->hasMany(KamarGambar::class);
    }
}
