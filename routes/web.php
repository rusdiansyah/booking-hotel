<?php

use App\Livewire\CheckInIndex;
use App\Livewire\CheckOutIndex;
use App\Livewire\Dashboard;
use App\Livewire\Favicon;
use App\Livewire\KamarEdit;
use App\Livewire\KamarIndex;
use App\Livewire\Login;
use App\Livewire\LogoHome;
use App\Livewire\LogoLogin;
use App\Livewire\LupaPassword;
use App\Livewire\PembayaranEdit;
use App\Livewire\PembayaranIndex;
use App\Livewire\PesananBayar;
use App\Livewire\PesananCreate;
use App\Livewire\PesananIndex;
use App\Livewire\PhotoUser;
use App\Livewire\Register;
use App\Livewire\RekeningIndex;
use App\Livewire\Role;
use App\Livewire\Setting;
use App\Livewire\TipeIndex;
use App\Livewire\User;
use App\Livewire\User\Dashboard as UserDashboard;
use App\Livewire\User\KamarList;
use App\Livewire\User\PembayaranList;
use App\Livewire\User\PesananBayar as UserPesananBayar;
use App\Livewire\User\PesananList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', Login::class)->middleware('guest')->name('login');
Route::get('/register', Register::class)->middleware('guest')->name('register');
Route::get('/forgot-password', LupaPassword::class)->middleware('guest')->name('forgot-password');

Route::group(['middleware' => ['auth', 'checkrole:Admin']], function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    Route::get('setting/identitas', Setting::class)->name('identitas');
    Route::get('setting/favicon', Favicon::class)->name('favicon');
    Route::get('setting/logo_login', LogoLogin::class)->name('logo_login');
    Route::get('setting/logo_home', LogoHome::class)->name('logo_home');

    Route::get('user/role', Role::class)->name('role');
    Route::get('user/user', User::class)->name('user');


    Route::get('hotel/rekening', RekeningIndex::class)->name('rekening');
    Route::get('hotel/tipe', TipeIndex::class)->name('tipe');
    Route::get('hotel/kamar', KamarIndex::class)->name('kamar');
    Route::get('hotel/kamar/{id}/edit', KamarEdit::class)->name('kamar.edit');

    Route::get('hotel/pesanan', PesananIndex::class)->name('pesanan');
    Route::get('hotel/pesanan/create', PesananCreate::class)->name('pesanan.create');
    Route::get('hotel/pesanan/{id}/bayar', PesananBayar::class)->name('pesanan.bayar');

    Route::get('hotel/pembayaran', PembayaranIndex::class)->name('pembayaran');
    Route::get('hotel/pembayaran/{id}/edit', PembayaranEdit::class)->name('pembayaran.edit');

    Route::get('hotel/checkIn', CheckInIndex::class)->name('checkIn');
    Route::get('hotel/checkOut', CheckOutIndex::class)->name('checkOut');
});

Route::group(['middleware' => ['auth', 'checkrole:User']], function () {
    Route::get('user/dashboard', UserDashboard::class)->name('user.dashboard');
    Route::get('user/kamarList', KamarList::class)->name('user.kamarList');
    Route::get('user/pesananList', PesananList::class)->name('user.pesananList');
    Route::get('user/pesanan/{id}/bayar', UserPesananBayar::class)->name('user.pesananBayar');
    Route::get('user/pembayaranList', PembayaranList::class)->name('user.pembayaranList');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('photouser', PhotoUser::class)->name('photouser');

    Route::get('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');
    // Route::get('errorPage', ErrorPage::class);
});
