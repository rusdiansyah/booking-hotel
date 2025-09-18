<div>
    <x-card-form judul="{{ $title }}" save="save">
        <div class="row">
            <div class="col-md-6">
                <x-form-select name="tipe_id" label="Tipe">
                    <option value="">-Pilih-</option>
                    @foreach ($this->listTipe() as $tipe)
                        <option value="{{ $tipe->id }}">{{ $tipe->nama }}</option>
                    @endforeach
                </x-form-select>
            </div>
            <div class="col-md-6">
                <x-form-input name="nama" label="Nama" />
            </div>
        </div>
        <x-form-text-area name="deskripsi" label="Deskripsi"></x-form-text-area>
        <div class="row">
            <div class="col-md-6">
                <x-form-input name="harga" label="Harga" type="number" />
            </div>
            <div class="col-md-6">
                <x-form-input name="jumlah" label="Jumlah" type="number" />
            </div>
        </div>
    </x-card-form>

    <x-card-table judul="Gambar Kamar">
        <table class="table table-hover text-nowrap table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Utama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            @if ($kamarGambar->count()>0)
                <tbody>
                    @foreach ($kamarGambar as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="product-img">
                                    <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->kamar_id }}" class="img-size-50">
                                </div>
                            </td>
                            <td>
                                @if ($item->utama)
                                    <span class="badge badge-success">
                                        <i class="fa fa-check"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <x-button-delete id="{{ $item->id }}" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @endif
        </table>
    </x-card-table>

    <x-form-modal title="Tambah Gambar" save="saveGambar">
        <x-form-input type="file" name="gambar" label="Gambar" />
        <x-form-check-box name="utama" label="Utama" />
    </x-form-modal>
</div>
@script
    <script>
        $wire.on('close-modal', () => {
            $(".btn-close").trigger("click");
        });

        $wire.on("confirm", (event) => {
            Swal.fire({
                title: "Yakin dihapus?",
                text: "Anda tidak dapat mengembalikannya!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.dispatch("delete", {
                        id: event.id
                    });
                }
            });
        });
    </script>
@endscript
