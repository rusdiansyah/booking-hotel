<?php

namespace App\Livewire;

use App\Models\Kamar;
use Livewire\Attributes\Title;
use Livewire\Component;

class PesananCreate extends Component
{
    #[Title('Pesanan')]
    public $title = 'Pesanan';

    public $id, $kamar_id,$user_id,$tanggal_mulai,$tanggal_selesai,$status;
    public function mount()
    {
        $this->title;
    }
    public function render()
    {
        $listKamar = Kamar::where('aktif',1)
        ->latest()
        ->paginate(9);
        return view('livewire.pesanan-create',[
            'listKamar' => $listKamar
        ]);
    }
}
