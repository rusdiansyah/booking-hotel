<div>
    <x-card-table judul="{{ $title }}">
        <x-table-search />

        <table class="table table-hover text-nowrap table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kamar</th>
                    <th>User</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Tanggal</th>
                    <th>Nomor</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->pembayaran->pesanan->kamar->nama }}</td>
                        <td>{{ $item->pembayaran->pesanan->user->name }}</td>
                        <td>{{ $item->pembayaran->pesanan->Tanggal_mulai }}</td>
                        <td>{{ $item->pembayaran->pesanan->Tanggal_selesai }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->nomor_kamar }}</td>
                        <td>
                            <x-button-edit id="{{ $item->id }}" type="button" modal="Ya">
                                Edit
                            </x-button-edit>
                            <x-button-delete id="{{ $item->id }}" />
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </x-card-table>

    <x-form-modal title="Check In">
        <x-form-select name="pembayaran_id" label="Pembayaran">
            <option value="">-Pilih-</option>
            @foreach ($this->listPembayaran() as $lb)
            <option value="{{ $lb->id }}">
                {{ $lb->pesanan->user->name }} -
                {{ $lb->pesanan->kamar->nama }}
            </option>
            @endforeach
        </x-form-select>
        <x-form-input name="nomor_kamar" label="Nomor Kamar" />
        <x-form-input type="datetime-local" name="tanggal" label="Tanggal" />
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
