<?php

namespace App\Livewire\User;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;
class PesananList extends Component
{
    use WithPagination;
    #[Title('Pesanan')]
    public $title = 'Pesanan';
    public $user_id;
    public $paginate = 10;
    public function mount()
    {
        $this->title;
        $this->user_id = Auth::user()->id;
    }
    public function render()
    {
        $data = Pesanan::latest()
            ->where('user_id',$this->user_id)
            ->with('kamar', 'user')
            ->paginate($this->paginate);
        return view('livewire.user.pesanan-list',[
            'data' => $data
        ]);
    }
    public function edit($id)
    {
        return $this->redirectRoute('user.pesananBayar', $id);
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
