<?php

namespace App\Livewire;

use App\Models\ChekIn;
use App\Models\ChekOut;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;


class Dashboard extends Component
{
    #[Title('Dashboard')]
    public $title='Dashboard';
    public $jmlUser=0;
    public $jmlKamar=0;
    public $jmlPesanan=0;
    public $jmlPembayaran=0;
    public $jmlCheckIn=0;
    public $jmlCheckOut=0;
    public function mount()
    {
        $this->title;
        $this->jmlUser = User::count();
        $this->jmlKamar = Kamar::count();
        $this->jmlPesanan = Pesanan::count();
        $this->jmlPembayaran = Pembayaran::where('status','Valid')->count();
        $this->jmlCheckIn = ChekIn::count();
        $this->jmlCheckOut = ChekOut::count();
    }
    public function render()
    {
        return view('livewire.dashboard');
    }
}
