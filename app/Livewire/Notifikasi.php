<?php

namespace App\Livewire;

use App\Models\Pesanan;
use Illuminate\Container\Attributes\Auth;
use Livewire\Component;

class Notifikasi extends Component
{
    public function render()
    {
        $data = Pesanan::where('status','Pesan')->get();
        return view('livewire.notifikasi',[
            'data' => $data
        ]);
    }
}
