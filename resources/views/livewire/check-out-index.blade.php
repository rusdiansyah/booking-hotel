<div>
    <x-card-table judul="{{ $title }}">
        <x-table-search />

        <table class="table table-hover text-nowrap table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Kamar</th>
                    <th>Tanggal</th>
                    <th>Check In</th>
                    <th>Nomor</th>
                    <th>Check Out</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->checkin->pembayaran->pesanan->user->name }}</td>
                        <td>{{ $item->checkin->pembayaran->pesanan->kamar->nama }}</td>
                        <td>{{ $item->checkin->pembayaran->pesanan->Tanggal_mulai }} s.d
                            {{ $item->checkin->pembayaran->pesanan->Tanggal_selesai }}
                        </td>
                        <td>{{ $item->checkin->tanggal }}</td>
                        <td>{{ $item->checkin->nomor_kamar }}</td>
                        <td>{{ $item->tanggal }}</td>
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
        <x-form-select name="chek_in_id" label="Nomor Kamar">
            <option value="">-Pilih-</option>
            @foreach ($this->listCheckIn() as $list)
            <option value="{{ $list->id }}">
                {{ $list->nomor_kamar }}
            </option>
            @endforeach
        </x-form-select>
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
