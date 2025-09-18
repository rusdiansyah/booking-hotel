<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable =[
        'kamar_id',
        'user_id',
        'Tanggal_mulai',
        'Tanggal_selesai',
        'status',
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class,'pesanan_id');
    }
}
