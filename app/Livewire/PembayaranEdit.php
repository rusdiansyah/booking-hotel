<?php

namespace App\Livewire;

use App\Models\InfoUser;
use App\Models\KamarGambar;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

class PembayaranEdit extends Component
{
    #[Title('Pembayaran Edit')]
    public $title = 'Pembayaran Edit';
    public $gambar;
    public $kamar_nama, $kamar_deskripsi, $kamar_harga, $kamar_tipe;
    public $alamat, $telp;
    public $pesanan_id, $kamar_id, $user_id, $Tanggal_mulai, $Tanggal_selesai, $status_pesanan;
    public $id,$metode, $bukti, $no_rekening_id,$bank, $status_pembayaran, $jmlHari, $subTotal;
    public function mount($id)
    {
        $this->title;
        $data = Pembayaran::findOrFail($id);
        $this->id = $data->id;
        $this->metode = $data->metode;
        $this->bukti = $data->bukti;
        $this->bank = $data->rekening->bank;
        $this->no_rekening_id = $data->no_rekening_id;
        $this->status_pembayaran = $data->status;
        $this->jmlHari = $data->jmlHari;
        $this->subTotal = $data->subTotal;

        // pesanan
        $this->pesanan_id = $data->pesanan_id;
        $this->kamar_id = $data->pesanan->kamar_id;
        $this->user_id = $data->pesanan->user_id;
        $this->Tanggal_mulai = $data->pesanan->Tanggal_mulai;
        $this->Tanggal_selesai = $data->pesanan->Tanggal_selesai;
        $this->status_pesanan = $data->pesanan->status;
        $this->kamar_nama = $data->pesanan->kamar->nama;
        $this->kamar_tipe = $data->pesanan->kamar->tipe->nama;
        $this->kamar_deskripsi = $data->pesanan->kamar->deskripsi;
        $this->kamar_harga = $data->pesanan->kamar->harga;
        $this->gambar = KamarGambar::where('kamar_id', $this->kamar_id)
            ->where('utama', 1)
            ->first();
        $infoUser = InfoUser::where('user_id', $this->user_id)->first();
        $this->alamat = $infoUser->alamat ?? '';
        $this->telp = $infoUser->telp ?? '';
    }
    #[Computed()]
    public function listGambar()
    {
        return KamarGambar::where('kamar_id', $this->kamar_id)
            ->where('utama', 0)
            ->get();
    }
    #[Computed()]
    public function listStatus()
    {
        return [
            'Konfirmasi',
            'Valid',
            'Batal',
        ];
    }
    public function render()
    {
        return view('livewire.pembayaran-edit');
    }

    public function savePembayaran()
    {
        $this->validate([
            'status_pembayaran' => 'required',
        ]);
        Pembayaran::where('id',$this->id)
        ->update([
            'status' => $this->status_pembayaran,
        ]);
        if($this->status_pembayaran=='Konfirmasi')
        {
            $status = 'Pesan';
        }elseif($this->status_pembayaran=='Valid')
        {
            $status = 'Pembayaran';
        }elseif ($this->status_pembayaran == 'Batal') {
            $status = 'Batal';
        }
        Pesanan::where('id', $this->id)
            ->update([
                'status' => $status,
            ]);
        return $this->redirectRoute('pembayaran');
    }
}
