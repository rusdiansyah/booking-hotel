<?php

namespace App\Livewire;

use App\Models\Pesanan;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;
class PesananIndex extends Component
{
    use WithPagination;
    #[Title('Pesanan')]
    public $title = 'Pesanan';
    public $search = '';
    public $paginate = 10;
    public function mount()
    {
        $this->title;
    }
    public function render()
    {
        $data = Pesanan::latest()
        ->whereHas('user',function($q){
            $q->where('name','like','%'.$this->search.'%');
        })
        ->orWhereHas('kamar',function($q){
            $q->where('nama','like','%'.$this->search.'%');
        })
        ->with('kamar','user')
        ->paginate($this->paginate);
        return view('livewire.pesanan-index',[
            'data' => $data
        ]);
    }
    public function addPost()
    {
        return $this->redirectRoute('pesanan.create');
    }

    public function edit($id)
    {
        return $this->redirectRoute('pesanan.bayar',$id);
    }
    public function cofirmDelete($id)
    {
        $this->dispatch('confirm', id: $id);
    }
    #[On('delete')]
    public function delete($id)
    {
        try {
            Pesanan::find($id)->delete();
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
