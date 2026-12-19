<?php

use Illuminate\Support\Facades\Route;
use App\Models\PaketWisata;
use App\Http\Controllers\ReservasiController;

// Halaman Home
Route::get('/', function () {
    $paketWisata = PaketWisata::where('status', 'tersedia')
        ->latest()
        ->take(3)
        ->get();

    return view('welcome', compact('paketWisata'));
});

// Daftar Paket Wisata
Route::get('/paket-wisata', function () {
    $paketWisata = PaketWisata::where('status', 'tersedia')
        ->where('kuota_tersedia', '>', 0)
        ->latest()
        ->get();

    return view('paket-wisata.index', compact('paketWisata'));
})->name('paket-wisata.index');

// Detail Paket Wisata
Route::get('/paket-wisata/{id}', function ($id) {
    $paket = PaketWisata::findOrFail($id);

    return view('paket-wisata.show', compact('paket'));
})->name('paket-wisata.show');

// Halaman Booking
Route::get('/booking', [ReservasiController::class, 'create'])
    ->name('reservasi.create');

// Proses Penyimpanan Booking
Route::post('/booking', [ReservasiController::class, 'store'])
    ->name('reservasi.store');

// Halaman Konfirmasi Reservasi
Route::get('/reservasi/{id}/success', [ReservasiController::class, 'success'])
    ->name('reservasi.success');
