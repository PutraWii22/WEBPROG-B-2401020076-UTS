<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParfumController;

Route::get('/', [ParfumController::class, 'home'])->name('home');
Route::get('/produk', [ParfumController::class, 'index']);
Route::get('/produk/{nama}', [ParfumController::class, 'detail']);
Route::get('/kategori/{kategori}', [ParfumController::class, 'kategori']);
Route::get('/tentang', [ParfumController::class, 'tentang']);
Route::get('/kontak', [ParfumController::class, 'kontak']);
Route::get('/merek/{merek}', [ParfumController::class, 'merek']);
