<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
    <div class="card bg-light d-flex flex-fill">
        @if ($gambar)
            <img src="{{ asset('storage/' . $gambar->gambar) }}" class="card-img-top" alt="">
        @endif
        <div class="card-header text-muted border-bottom-0">
            {{ $item->tipe->nama }}
        </div>
        <div class="card-body pt-0">
            <div class="row">
                @foreach ($this->listGambar as $lg)
                    <div class="product-img">
                        <img src="{{ asset('storage/' . $lg->gambar) }}" alt="" class="p-1" width="120">
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12">
                    <h2 class="lead"><b>{{ $item->nama }}</b></h2>
                    <p class="text-muted text-sm"><b>Deskripsi: </b> <br> {{ $item->deskripsi }} </p>
                    <ul class="ml-4 mb-0 fa-ul text-muted">
                        <li class="small"><span class="fa-li"><i class="fas fa-lg fa-bullhorn"></i></span> Harga:
                            {{ number_format($item->harga) }}/malam</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="text-right">
                <button wire:click="pesan({{ $item->id }})" class="btn btn-sm btn-info">
                    <i class="fas fa-check"></i> Pesan
                </button>
            </div>
        </div>
    </div>
</div>
