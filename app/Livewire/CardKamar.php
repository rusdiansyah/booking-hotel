<?php

namespace App\Livewire;

use App\Models\KamarGambar;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CardKamar extends Component
{
    public $item;
    public $user_id;
    public $gambar;
    public function mount($item)
    {
        // dd($item->id);
        $this->item = $item;
        $this->user_id = Auth::user()->id;
        $this->gambar = KamarGambar::where('kamar_id',$item->id)
        ->where('utama',1)
        ->first();
        // dd($this->gambar);
    }
    #[Computed]
    public function listGambar()
    {
        return KamarGambar::where('kamar_id',$this->item->id)
        ->where('utama',0)
        ->get();
    }
    public function render()
    {
        return view('livewire.card-kamar');
    }
    public function pesan($id)
    {
        Pesanan::updateOrCreate([
            'kamar_id' => $id,
            'user_id' => $this->user_id,
            'status' => 'Pesan',
        ],[
            'Tanggal_mulai' => date('Y-m-d'),
            'Tanggal_selesai' => date('Y-m-d'),
        ]);
        $this->dispatch('swal', [
            'title' => 'Success!',
            'text' => 'Pesanan berhasil disimpan',
            'icon' => 'success',
        ]);
    }
}
