<div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $kamar_nama }}</h3>
            <div class="card-tools">
                <a href="{{ route('pembayaran') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-arrow-alt-circle-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $gambar->gambar) }}" alt="{{ $kamar_nama }}" width="100%">
                    <div class="row p-2">
                        @foreach ($this->listGambar() as $lg)
                            <img src="{{ asset('storage/' . $lg->gambar) }}" alt="{{ $lg->id }}" width="120"
                                class="m-2">
                        @endforeach
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="text-primary">{{ $kamar_tipe }}</h5>
                    <h5>{{ $kamar_nama }}</h5>
                    <p>{{ $kamar_deskripsi }}</p>
                    <h5>Rp {{ number_format($kamar_harga) }} / malam</h5>
                    <hr>
                    Tanggal <h5 class="text-primary"><b>{{ $Tanggal_mulai }} s.d {{ $Tanggal_selesai }}</b></h5>
                    Nomor Telepon/WA <h5 class="text-primary"><b>{{ $telp }}</b></h5>
                    Alamat <p>{{ $alamat }}</p>

                    <h5 class="text-success">Lama <b>{{ $jmlHari }}</b> Hari</h5>
                    <h4 class="text-success">Total Pembayaran <b>Rp {{ number_format($subTotal) }}.-</b></h4>
                    <hr>
                    <h5>Pembayaran Transfer Via Bank {{ $bank }}</h5>
                    <a href="{{ asset('storage/' . $bukti) }}" class="btn btn-primary" target="_blank">
                        <i class="fa fa-eye"></i> Lihat Bukti</a>

                    <form wire:submit="savePembayaran">
                        <x-form-select name="status_pembayaran" label="Status">
                            @foreach ($this->listStatus() as $ls)
                                <option value="{{ $ls }}">{{ $ls }}</option>
                            @endforeach
                        </x-form-select>
                        <x-button-save type="submit" />
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
