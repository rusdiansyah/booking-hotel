<div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $kamar_nama }}</h3>
            <div class="card-tools">
                <a href="{{ route('user.pesananList') }}" class="btn btn-sm btn-primary">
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
                    <form wire:submit="saveBayar">
                        <div class="row">
                            <div class="col-md-6">
                                <x-form-input type="date" name="Tanggal_mulai" label="Dari Tanggal"
                                    wire:change="hitungHari()" />
                            </div>
                            <div class="col-md-6">
                                <x-form-input type="date" name="Tanggal_selesai" label="Sampai Tanggal"
                                    wire:change="hitungHari()" />
                            </div>
                        </div>
                        <x-form-input name="nik" label="NIK" />
                        <x-form-input name="telp" label="No HP" />
                        <x-form-text-area name="alamat" label="Alamat" />
                        <hr>
                        <h5 class="text-success">Lama <b>{{ $jmlHari }}</b> Hari</h5>
                        <h4 class="text-success">Total Pembayaran <b>Rp {{ number_format($subTotal) }}.-</b></h4>
                        <x-form-select name="no_rekening_id" label="Rekening Bank">
                            <option value="">-Pilih-</option>
                            @foreach ($this->listRekening() as $lb)
                            <option value="{{ $lb->id }}">
                                {{ $lb->bank }} - {{ $lb->nomor }} - {{ $lb->nama }}
                            </option>
                            @endforeach
                        </x-form-select>
                        <x-form-input type="file" name="bukti" label="Bukti Bayar" />
                        <x-button-save type="submit" />
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
