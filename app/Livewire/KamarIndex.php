<?php

namespace App\Livewire;

use App\Models\Kamar;
use App\Models\KamarGambar;
use App\Models\Tipe;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class KamarIndex extends Component
{
    use WithPagination;
    #[Title('Kamar')]
    public $title = 'Kamar';
    public $search = '';
    public $paginate = 10;
    public $postAdd = false;
    public $isStatus;

    public $id,$tipe_id, $nama,$slug,$deskripsi,$harga,$jumlah,$aktif;

    public function mount()
    {
        $this->title;
        $this->isStatus = 'create';
    }
    #[Computed]
    public function listTipe()
    {
        return Tipe::all();
    }
    public function render()
    {
        $data = Kamar::when($this->search, function ($query) {
            $query->where('nama', 'like', "%{$this->search}%");
        })
            ->paginate($this->paginate);
        return view('livewire.kamar-index',[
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
        $this->tipe_id = '';
        $this->nama = '';
        $this->deskripsi = '';
        $this->harga = '';
        $this->jumlah = '';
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
        return $this->redirectRoute('kamar.edit',$id);
        // dd($id);
        // $this->isStatus = 'edit';
        // $data = Kamar::find($id);
        // $this->id = $data->id;
        // $this->tipe_id = $data->tipe_id;
        // $this->nama = $data->nama;
        // $this->deskripsi = $data->deskripsi;
        // $this->harga = $data->harga;
        // $this->jumlah = $data->jumlah;
        // $this->aktif = (bool) $data->aktif;
    }

    public function editGambar($id)
    {
        $gambar = KamarGambar::where('kamar_id',$id)->get();
    }
    public function save()
    {
        $record = $this->validate([
            'tipe_id' => 'required',
            'nama' => 'required|min:3|unique:kamars,nama,' . $this->id,
            'deskripsi' => 'required',
            'harga' => 'required',
            'jumlah' => 'required',
        ]);
        $record['slug'] = Str::slug($this->nama, '-');
        $record['aktif'] = (bool) $this->aktif;
        // dd($record);
        Kamar::updateOrCreate(['id' => $this->id], $record);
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
            Kamar::find($id)->delete();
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
