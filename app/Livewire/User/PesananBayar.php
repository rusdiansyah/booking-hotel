<?php

namespace App\Livewire\User;

use App\Models\InfoUser;
use App\Models\KamarGambar;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Rekening;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

class PesananBayar extends Component
{
    use WithFileUploads;
    #[Title('Pesanan Bayar')]
    public $title = 'Pesanan Bayar';
    public $gambar;
    public $kamar_nama, $kamar_deskripsi, $kamar_harga, $kamar_tipe;
    public $alamat, $telp,$nik;
    public $id, $kamar_id, $user_id, $Tanggal_mulai, $Tanggal_selesai, $status_pesanan;
    public $metode, $bukti, $no_rekening_id, $status_pembayaran, $jmlHari, $subTotal;
    public function mount($id)
    {
        $this->title;
        $data = Pesanan::findOrFail($id);
        $this->id = $data->id;
        $this->kamar_id = $data->kamar_id;
        $this->user_id = $data->user_id;
        $this->Tanggal_mulai = $data->tanggal_mulai;
        $this->Tanggal_selesai = $data->tanggal_selesai;
        $this->status_pesanan = $data->status;
        $this->kamar_nama = $data->kamar->nama;
        $this->kamar_tipe = $data->kamar->tipe->nama;
        $this->kamar_deskripsi = $data->kamar->deskripsi;
        $this->kamar_harga = $data->kamar->harga;
        $this->gambar = KamarGambar::where('kamar_id', $this->kamar_id)
            ->where('utama', 1)
            ->first();
        $infoUser = InfoUser::where('user_id', $this->user_id)->first();
        $this->alamat = $infoUser->alamat ?? '';
        $this->telp = $infoUser->telp ?? '';
        $this->nik = $infoUser->nik ?? '';
    }
    #[Computed()]
    public function listGambar()
    {
        return KamarGambar::where('kamar_id', $this->kamar_id)
            ->where('utama', 0)
            ->get();
    }
    #[Computed]
    public function listRekening()
    {
        return Rekening::where('aktif', 1)
            ->get();
    }
    public function render()
    {
        return view('livewire.user.pesanan-bayar');
    }
    public function hitungHari()
    {
        // Pastikan properti Tanggal_mulai dan Tanggal_selesai ada
        if (!$this->Tanggal_mulai || !$this->Tanggal_selesai) {
            // throw new \Exception('Tanggal mulai atau tanggal selesai tidak boleh kosong.');
            return $this->jmlHari = 0;
        }

        // Konversi ke instance Carbon jika belum
        $tanggalMulai = $this->Tanggal_mulai instanceof Carbon
            ? $this->Tanggal_mulai
            : Carbon::parse($this->Tanggal_mulai);

        $tanggalSelesai = $this->Tanggal_selesai instanceof Carbon
            ? $this->Tanggal_selesai
            : Carbon::parse($this->Tanggal_selesai);

        // Hitung selisih hari
        $selisihHari = $tanggalMulai->diffInDays($tanggalSelesai);

        // Kembalikan selisih hari (absolut, tanpa mempedulikan urutan)
        $this->jmlHari = abs($selisihHari);
        $this->subTotal = $this->kamar_harga * $this->jmlHari;
        // return abs($selisihHari);
    }

    public function saveBayar()
    {
        // dd($this->all());
        $this->validate([
            'Tanggal_mulai' => 'required|date',
            'Tanggal_selesai' => 'required|date',
            'nik' => 'required|min:15|max:16',
            'telp' => 'required|min:5',
            'alamat' => 'required',
            'bukti' => 'required|image|max:2048',
            'no_rekening_id' => 'required',
        ]);
        InfoUser::updateOrCreate(['user_id' => $this->user_id], [
            'telp' => $this->telp,
            'alamat' => $this->alamat,
            'nik' => $this->nik,
        ]);
        $bayar['pesanan_id'] = $this->id;
        $bayar['metode'] = 'Transfer';
        $bayar['bukti'] =  $this->bukti->store('bukti_bayar', 'public');
        $bayar['no_rekening_id'] = $this->no_rekening_id;
        $bayar['status'] = 'Konfirmasi';
        $bayar['jmlHari'] = $this->jmlHari;
        $bayar['subTotal'] = $this->subTotal;
        // dd($record);
        Pembayaran::create($bayar);
        Pesanan::where('id', $this->id)
            ->update([
                'Tanggal_mulai' => $this->Tanggal_mulai,
                'Tanggal_selesai' => $this->Tanggal_selesai,
                'status' => 'Pembayaran'
            ]);
        return $this->redirectRoute('user.pesananList');
    }
}
