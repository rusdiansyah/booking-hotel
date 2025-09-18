<?php

namespace App\Livewire;

use App\Models\ChekIn;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class CheckInIndex extends Component
{
    use WithPagination;
    #[Title('Check In')]
    public $title = 'Check In';
    public $search = '';
    public $paginate = 10;
    public $postAdd = false;
    public $isStatus;
    public $pembayaran_id, $nomor_kamar, $tanggal;
    public function mount()
    {
        $this->title;
    }
    #[Computed]
    public function listPembayaran()
    {
        return Pembayaran::latest()
        ->where('status', 'Valid')
        ->whereHas('pesanan',function($q){
            $q->where('status','Pembayaran');
        })
        ->get();
    }
    public function render()
    {
        $data = ChekIn::latest()
            ->whereHas('pembayaran.pesanan.user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('pembayaran.pesanan.kamar', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%');
            })
            ->with('pembayaran.pesanan.kamar', 'pembayaran.pesanan.user')
            ->paginate($this->paginate);
        return view('livewire.check-in-index', [
            'data' => $data
        ]);
    }
    public function addPost()
    {
        $this->postAdd = true;
        $this->isStatus = 'create';
        $this->pembayaran_id = null;
        $this->nomor_kamar = null;
        $this->tanggal = null;
    }
    public function close()
    {
        $this->postAdd = false;
    }
    public function save()
    {
        // dd($this->all());
        $record = $this->validate([
            'pembayaran_id' => 'required',
            'tanggal' => 'required',
            'nomor_kamar' => 'required',
        ]);
        $pembayaran = Pembayaran::where('id', $this->pembayaran_id)->first();
        Pesanan::where('id', $pembayaran->pesanan_id)
            ->update([
                'status' => 'CheckIn',
            ]);
        ChekIn::create($record);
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
            $co = ChekIn::find($id);
            $co->delete();
            Pesanan::latest()
                ->whereHas('pembayaran', function ($q) use ($co) {
                    $q->where('id', $co->pembayaran_id);
                })
                ->update([
                    'status' => 'Pembayaran',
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
