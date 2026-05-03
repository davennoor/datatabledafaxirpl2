<?php

use App\Http\Controllers\DafaController;
use Illuminate\Support\Facades\Route;

Route::get('/',[ DafaController::class, 'home'])->name('home');
Route::get('/login',[ DafaController::class, 'login'])->name('login');
Route::post('/postlogin',[ DafaController::class, 'postlogin'])->name('postlogin');
Route::get('/produk',[ DafaController::class, 'produk'])->name('produk');
Route::get('/keranjang',[ DafaController::class, 'keranjang'])->name('keranjang');
Route::get('/summary',[ DafaController::class, 'summary'])->name('summary');
Route::get('/edit/{produk}',[DafaController::class, 'edit'])->name('edit');
Route::post('/update/{produk}',[DafaController::class, 'editproduk'])->name('editproduk');
Route::get('/hapus/{produk}',[DafaController::class, 'hapus'])->name('hapus');
Route::get('/tampiltambahproduk',[DafaController::class, 'tampiltambahproduk'])->name('tampiltambahproduk');
Route::post('/tambahproduk', [DafaController::class, 'tambahproduk'])->name('tambahproduk');
