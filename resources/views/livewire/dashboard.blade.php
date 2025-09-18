<div>
    <x-card judul="{{ $title }}" >
    <h6 class="card-title">Hi <b>{{ Auth::user()->name }} [{{ Auth::user()->role->nama }}]</b> selamat datang
                di Sistem Informasi {{ config('app.name') }}</h6>
    </x-card>
    <div class="row">
        <x-chart warna="primary" judul="Jumlah User" jumlah="{{ $jmlUser }}" icon="person-add" route="user" />
        <x-chart warna="primary" judul="Jumlah Kamar" jumlah="{{ $jmlKamar }}" icon="laptop" route="kamar" />
        <x-chart warna="info" judul="Jumlah Pesanan" jumlah="{{ $jmlPesanan }}" icon="calendar" route="pesanan" />
        <x-chart warna="info" judul="Jumlah Pembayaran" jumlah="{{ $jmlPembayaran }}" icon="checkmark-circled" route="pembayaran" />
        <x-chart warna="success" judul="Jumlah CheckIn" jumlah="{{ $jmlCheckIn }}" icon="location" route="checkIn" />
        <x-chart warna="success" judul="Jumlah CheckOut" jumlah="{{ $jmlCheckOut }}" icon="shuffle" route="checkOut" />
    </div>
</div>
