<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParfumController;
use App\Http\Controllers\KeranjangController;

Route::get('/', [ParfumController::class, 'home'])->name('home');
Route::get('/produk', [ParfumController::class, 'index']);
Route::get('/produk/{nama}', [ParfumController::class, 'detail']);
Route::get('/kategori/{kategori}', [ParfumController::class, 'kategori']);
Route::get('/tentang', [ParfumController::class, 'tentang']);
Route::get('/kontak', [ParfumController::class, 'kontak']);
Route::get('/merek/{merek}', [ParfumController::class, 'merek']);
Route::post('/pesan', [ParfumController::class, 'pesan']);
Route::post('/keranjang', [KeranjangController::class, 'store']);
Route::get('/keranjang', [KeranjangController::class, 'index']);
Route::post('/keranjang/{id}/hapus', [KeranjangController::class, 'destroy']);
Route::post('/keranjang/{id}/update', [KeranjangController::class, 'update']);
Route::post('/checkout', [KeranjangController::class, 'checkout']);