<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\PembelianController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false ]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('barang', BarangController::class);
Route::resource('pembeli', PembeliController::class);
Route::resource('pesanan', PesananController::class);
Route::resource('suplier', SuplierController::class);
Route::resource('pembelian', PembelianController::class);

Route::group(['sneat' => 'admin', 'middleware' => ['auth']], function () {
    Route::get('/', function () {
        return view('layouts.sneat');
    });
});