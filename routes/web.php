<?php

use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;
Route::get('/', [PortofolioController::class, 'index'])->name('portofolio.index');
Route::post('/kontak', [PortofolioController::class, 'kirimKontak'])->name('kontak.kirim');