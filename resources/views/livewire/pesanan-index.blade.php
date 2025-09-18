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
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr x-data="{ status: '{{ $item->status }}' }">
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kamar->nama }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->Tanggal_mulai }}</td>
                        <td>{{ $item->Tanggal_selesai }}</td>
                        <td>
                            <span x-show="status === 'Pesan'" class="badge badge-warning"> {{ $item->status }}</span>
                            <span x-show="status === 'Pembayaran'" class="badge badge-info"> {{ $item->status }}</span>
                            <span x-show="status === 'CheckIn'" class="badge badge-success"> {{ $item->status }}</span>
                            <span x-show="status === 'CheckOut'" class="badge badge-success"> {{ $item->status }}</span>
                            <span x-show="status === 'Batal'" class="badge badge-danger"> {{ $item->status }}</span>
                        </td>
                        <td>
                            @if ($item->status == 'Pesan')
                                <x-button-edit id="{{ $item->id }}" type="button" modal="Tidak">
                                    Bayar
                                </x-button-edit>
                                <x-button-delete id="{{ $item->id }}" />
                            @endif
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </x-card-table>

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
