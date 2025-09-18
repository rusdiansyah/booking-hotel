<?php

namespace App\Livewire;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;
class PembayaranIndex extends Component
{
    use WithPagination;
    #[Title('Pembayaran')]
    public $title = 'Pembayaran';
    public $search = '';
    public $paginate = 10;
    public function mount()
    {
        $this->title;
    }

    public function render()
    {
        $data = Pembayaran::latest()
            ->whereHas('pesanan.user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('pesanan.kamar', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%');
            })
            ->with('pesanan.kamar', 'pesanan.user')
            ->paginate($this->paginate);
        return view('livewire.pembayaran-index', [
            'data' => $data
        ]);
    }

    public function edit($id)
    {
        return $this->redirectRoute('pembayaran.edit',$id);
    }
    public function cofirmDelete($id)
    {
        $this->dispatch('confirm', id: $id);
    }
    #[On('delete')]
    public function delete($id)
    {
        try {
            $pembayaran = Pembayaran::findOrFail($id);
            Pesanan::where('id', $pembayaran->pesanan_id)
            ->update([
                'status' => 'Pesan'
            ]);
            $pembayaran->delete();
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
