<div>
    <x-card-table judul="{{ $title }}">
        <x-table-search />

        <table class="table table-hover text-nowrap table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tipe</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tipe->nama }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ number_format($item->harga) }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->aktif }}</td>
                        <td>
                            <x-button-edit id="{{ $item->id }}" type="button" modal="Tidak" />
                            <x-button-delete id="{{ $item->id }}" />
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </x-card-table>

    {{-- modal --}}
    <x-form-modal save="save" title="{{ $title }}" size="modal-lg">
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
                <x-form-input name="harga" label="Harga" type="number"/>
            </div>
            <div class="col-md-6">
                <x-form-input name="jumlah" label="Jumlah" type="number"/>
            </div>
        </div>
        <x-form-check-box name="aktif" label="Aktif" />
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
