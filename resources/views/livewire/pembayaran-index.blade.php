<div wire:poll>
    <x-card-table judul="{{ $title }}">
        <x-table-search />
        <table class="table table-hover text-nowrap table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Kamar</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Sub Total</th>
                    <th>Metode</th>
                    <th>Bank</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr x-data="{ status: '{{ $item->status }}' }">
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->pesanan->user->name }}</td>
                        <td>{{ $item->pesanan->kamar->nama }}</td>
                        <td>{{ number_format($item->pesanan->kamar->harga) }}</td>
                        <td>{{ $item->pesanan->Tanggal_mulai }} s.d
                            {{ $item->pesanan->Tanggal_selesai }}
                        </td>
                        <td>{{ $item->jmlHari }}</td>
                        <td>{{ number_format($item->subTotal) }}</td>
                        <td>{{ $item->metode }}</td>
                        <td>{{ $item->rekening->bank ?? '' }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank">
                                <i class="fa fa-eye"></i> Lihat</a>
                        </td>
                        <td>
                            <span x-show="status === 'Konfirmasi'" class="badge badge-info"> {{ $item->status }}</span>
                            <span x-show="status === 'Valid'" class="badge badge-success"> {{ $item->status }}</span>
                            <span x-show="status === 'Batal'" class="badge badge-danger"> {{ $item->status }}</span>
                        </td>
                        <td>

                            <x-button-edit id="{{ $item->id }}" type="button" modal="Tidak">
                                Edit
                            </x-button-edit>
                            <x-button-delete id="{{ $item->id }}" />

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
