<?php

namespace App\Livewire;

use App\Models\ChekIn;
use App\Models\ChekOut;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class CheckOutIndex extends Component
{
    use WithPagination;
    #[Title('Check Out')]
    public $title = 'Check Out';
    public $search = '';
    public $paginate = 10;
    public $postAdd = false;
    public $isStatus;
    public $pembayaran_id, $nomor_kamar, $tanggal_in;
    public $id, $chek_in_id, $tanggal;
    public function mount()
    {
        $this->title;
    }
    #[Computed()]
    public function listCheckIn()
    {
        return ChekIn::latest()
            ->whereHas('pembayaran', function ($q) {
                $q->whereHas('pesanan', function ($q) {
                    $q->where('status', 'CheckIn');
                });
            })
            // ->with('checkin.pembayaran')
            ->get();
    }
    public function render()
    {
        $data = ChekOut::latest()
            ->whereHas('checkin.pembayaran.pesanan.user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('checkin.pembayaran.pesanan.kamar', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%');
            })
            ->with('checkin.pembayaran.pesanan.kamar', 'checkin.pembayaran.pesanan.user')
            ->paginate($this->paginate);
        return view('livewire.check-out-index', [
            'data' => $data
        ]);
    }
    public function addPost()
    {
        $this->postAdd = true;
        $this->isStatus = 'create';
        $this->chek_in_id = null;
        $this->tanggal = null;
    }
    public function close()
    {
        $this->postAdd = false;
    }
    public function edit($id)
    {
        $this->isStatus = 'edit';
        $data = ChekOut::find($id);
        $this->id = $data->id;
        $this->chek_in_id = $data->chek_in_id;
        $this->tanggal = $data->tanggal;
    }
    public function save()
    {
        // dd($this->all());
        $record = $this->validate([
            'chek_in_id' => 'required',
            'tanggal' => 'required',
        ]);
        $checkin = ChekIn::where('id', $this->chek_in_id)->first();
        $pembayaran = Pembayaran::where('id', $checkin->pembayaran_id)->first();
        Pesanan::where('id', $pembayaran->pesanan_id)
            ->update([
                'status' => 'CheckOut',
            ]);
        ChekOut::create($record);
        $this->dispatch('swal', [
            'title' => 'Success!',
            'text' => 'Data berhasil disimpan',
            'icon' => 'success',
        ]);
        $this->close();
    }
    public function cofirmDelete($id)
    {
        $this->dispatch('confirm', id: $id);
    }
    #[On('delete')]
    public function delete($id)
    {
        try {
            $co = ChekOut::find($id);
            $co->delete();
            Pesanan::latest()
                ->whereHas('pembayaran', function ($q) use ($co) {
                    $q->whereHas('checkin', function ($q) use ($co) {
                        $q->where('id', $co->chek_in_id);
                    });
                })
                ->update([
                    'status' => 'CheckIn',
                ]);
            $this->dispatch('swal', [
                'title' => 'Success!',
                'text' => 'Data berhasil dihapus',
                'icon' => 'success',
            ]);
        } catch (Throwable $e) {
            report($e);
            $this->dispatch('swal', [
                'title' => 'Error!',
                'text' => 'Data tidak dapat dihapus',
                'icon' => 'Error',
            ]);
            return false;
        }
    }
}
