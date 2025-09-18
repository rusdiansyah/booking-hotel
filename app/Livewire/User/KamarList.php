<?php

namespace App\Livewire\User;

use App\Models\Kamar;
use Livewire\Attributes\Title;
use Livewire\Component;

class KamarList extends Component
{
    #[Title('Daftar Kamar')]
    public $title = 'Daftar Kamar';
    public function render()
    {
        $listKamar = Kamar::where('aktif', 1)
            ->latest()
            ->paginate(9);
        return view('livewire.user.kamar-list',[
            'listKamar' => $listKamar
        ]);
    }
}
