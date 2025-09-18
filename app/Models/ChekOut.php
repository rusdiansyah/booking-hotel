<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChekOut extends Model
{
    protected $fillable = [
        'chek_in_id',
        'tanggal',
    ];

    public function checkin()
    {
        return $this->belongsTo(ChekIn::class, 'chek_in_id');
    }
}
