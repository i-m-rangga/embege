<?php

use App\Modules\Kontak\Http\Controllers\KontakController;
use Illuminate\Support\Facades\Route;

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');
