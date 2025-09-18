<?php

namespace App\Livewire;

use App\Models\Rekening;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class RekeningIndex extends Component
{
    use WithPagination;
    #[Title('Rekening Bank')]
    public $title = 'Rekening Bank';
    public $search = '';
    public $paginate = 10;
    public $postAdd = false;
    public $isStatus;

    public $id,$bank,$nomor, $nama,$aktif;

    public function mount()
    {
        $this->title;
        $this->isStatus = 'create';
    }
    public function render()
    {
        $data = Rekening::when($this->search, function ($query) {
            $query->where('nama', 'like', "%{$this->search}%");
        })
            ->paginate($this->paginate);
        return view('livewire.rekening-index',[
            'data' => $data
        ]);
    }
    public function udaptedSearch()
    {
        $this->resetPage();
    }
    public function blankForm()
    {
        $this->id = null;
        $this->bank = '';
        $this->nomor = '';
        $this->nama = '';
        $this->aktif = (bool) false;
    }
    public function addPost()
    {
        $this->postAdd = true;
        $this->isStatus = 'create';
        $this->blankForm();
    }
    public function close()
    {
        $this->postAdd = false;
    }

    public function edit($id)
    {
        $this->isStatus = 'edit';
        $data = Rekening::find($id);
        $this->id = $data->id;
        $this->bank = $data->bank;
        $this->nomor = $data->nomor;
        $this->nama = $data->nama;
        $this->aktif =(bool) $data->aktif;
    }
    public function save()
    {
        $record = $this->validate([
            'bank' => 'required',
            'nomor' => 'required|min:3|unique:rekenings,nomor,' . $this->id,
            'nama' => 'required',
        ]);
        $record['aktif'] = (bool) $this->aktif;
        Rekening::updateOrCreate(['id' => $this->id], $record);
        if ($this->isStatus == 'create') {
            $this->dispatch('swal', [
                'title' => 'Success!',
                'text' => 'Data berhasil disimpan',
                'icon' => 'success',
            ]);
            $this->addPost();
        } else {
            $this->dispatch('swal', [
                'title' => 'Success!',
                'text' => 'Data berhasil diedit',
                'icon' => 'success',
            ]);
        }
        $this->dispatch('close-modal');
    }
    public function cofirmDelete($id)
    {
        $this->dispatch('confirm', id: $id);
    }
    #[On('delete')]
    public function delete($id)
    {
        try {
            Rekening::find($id)->delete();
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
