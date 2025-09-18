@props(['warna' => config('app.warna'), 'judul','modal'=>'Ya'])
<div class="card card-{{ $warna }}">
    <div class="card-header">
        <h3 class="card-title">Data {{ $judul }}</h3>
        <div class="card-tools">
            @if ($modal=='Ya')
            <x-button-add type="button" modal="Ya" />
            @else
            <x-button-add type="button" modal="Tidak" />
            @endif
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        {{ $slot }}
    </div>
</div>
