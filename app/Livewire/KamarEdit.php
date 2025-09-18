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
use Livewire\WithFileUploads;
use Throwable;

class KamarEdit extends Component
{
    use WithFileUploads;
    #[Title('Kamar Edit')]
    public $title='Kamar Edit';
    public $postAdd = false, $isStatus;
    public $id, $tipe_id, $nama, $slug, $deskripsi, $harga, $jumlah, $aktif;
    public $gambar,$utama;
    public function mount($id)
    {
        $this->title;
        $data = Kamar::findOrFail($id);
        $this->id = $data->id;
        $this->tipe_id = $data->tipe_id;
        $this->nama = $data->nama;
        $this->deskripsi = $data->deskripsi;
        $this->harga = $data->harga;
        $this->jumlah = $data->jumlah;
        $this->aktif =(bool) $data->aktif;

    }
    #[Computed()]
    public function listTipe()
    {
        return Tipe::all();
    }
    public function render()
    {
        $kamarGambar = KamarGambar::where('kamar_id',$this->id)->get();
        return view('livewire.kamar-edit',[
            'kamarGambar' => $kamarGambar
        ]);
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
        Kamar::updateOrCreate(['id' => $this->id], $record);
        $this->dispatch('swal', [
            'title' => 'Success!',
            'text' => 'Data berhasil disimpan',
            'icon' => 'success',
        ]);
    }
    public function addPost()
    {
        $this->postAdd = true;
        $this->isStatus = 'create';
        $this->gambar = null;
        $this->utama = (bool) false;
    }
    public function close()
    {
        $this->postAdd = false;
    }

    public function saveGambar()
    {
        // dd($this->all());
        $this->validate([
            'gambar' => 'required|image|max:2048',
        ]);
        $data['kamar_id'] = $this->id;
        $data['gambar'] = $this->gambar->store('produk', 'public');
        $data['utama'] = (bool) $this->utama;
        KamarGambar::create($data);
        $this->dispatch('swal', [
            'title' => 'Success!',
            'text' => 'Data berhasil diupload',
            'icon' => 'success',
        ]);
    }
    public function cofirmDelete($id)
    {
        $this->dispatch('confirm', id: $id);
    }
    #[On('delete')]
    public function delete($id)
    {
        try {
            KamarGambar::find($id)->delete();
            $this->dispatch('swal', [
                'title' => 'Success!',
                'text' => 'Gambar berhasil dihapus',
                'icon' => 'success',
            ]);
        } catch (Throwable $e) {
            report($e);
            $this->dispatch('swal', [
                'title' => 'Error!',
                'text' => 'Gambar tidak dapat dihapus',
                'icon' => 'Error',
            ]);
            return false;
        }
    }
}
