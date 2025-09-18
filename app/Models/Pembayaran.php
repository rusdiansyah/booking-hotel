<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'pesanan_id',
        'metode',
        'bukti',
        'no_rekening_id',
        'status',
        'subTotal',
        'jmlHari',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function checkin()
    {
        return $this->hasOne(ChekIn::class,'pembayaran_id');
    }

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'no_rekening_id');
    }
}
