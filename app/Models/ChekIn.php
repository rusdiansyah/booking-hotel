<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChekIn extends Model
{
    protected $fillable = [
        'pembayaran_id',
        'nomor_kamar',
        'tanggal',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }
}
