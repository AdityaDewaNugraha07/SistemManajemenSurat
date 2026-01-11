<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardLivewire;
use App\Livewire\DataPenerimaSuratLivewire;
use App\Livewire\DataPenggunaSistemLivewire;
use App\Livewire\DisposisiLivewire;
use App\Livewire\LoginLivewire;
use App\Livewire\SuratKeluarLivewire;
use App\Livewire\SuratMasukLivewire;

// Middleware untuk otentikasi
Route::get('/', LoginLivewire::class)->name('login')->middleware('guest');

Route::middleware('auth')->group(function () {
    // Menu yang bisa diakses oleh User dan Admin
    Route::get('/dashboard', DashboardLivewire::class)->name('dashboard');
    Route::get('/disposisi', DisposisiLivewire::class)->name('disposisi');
    Route::get('/surat-keluar', SuratKeluarLivewire::class)->name('surat-keluar');

    // Menu khusus Admin
    Route::middleware(\App\Http\Middleware\RoleMiddleware::class . ':Admin')->group(function () {
        Route::get('/surat-masuk', SuratMasukLivewire::class)->name('surat-masuk');
        Route::get('/data-penerima-surat', DataPenerimaSuratLivewire::class)->name('data-penerima-surat');
        Route::get('/data-pengguna-sistem', DataPenggunaSistemLivewire::class)->name('data-pengguna-sistem');
    });
});