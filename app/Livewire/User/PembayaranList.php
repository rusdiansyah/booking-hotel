<?php

namespace App\Livewire\User;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class PembayaranList extends Component
{
    use WithPagination;
    #[Title('Pembayaran')]
    public $title = 'Pembayaran';
    public $search = '';
    public $paginate = 10;
    public $user_id;
    public function mount()
    {
        $this->title;
        $this->user_id = Auth::user()->id;
    }
    public function render()
    {
        $data = Pembayaran::latest()
            ->whereHas('pesanan',function($q){
                $q->where('user_id',$this->user_id);
            })
            ->with('pesanan')
            ->paginate($this->paginate);
        return view('livewire.user.pembayaran-list',[
            'data' => $data
        ]);
    }
}
