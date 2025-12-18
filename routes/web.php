<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/transaksi/{transaksi}/print', function (App\Models\Transaksi $transaksi) {
    return view('transaksi.print', compact('transaksi'));
})->name('transaksi.print');

// Route untuk generate laporan
Route::get('/laporan/generate', [LaporanController::class, 'generate'])
    ->name('laporan.generate');
