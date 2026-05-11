<?php

use App\Modules\Resep\Http\Controllers\ResepController;
use Illuminate\Support\Facades\Route;

Route::get('/resep', [ResepController::class, 'index'])->name('resep.index');
Route::get('/resep/{id}', [ResepController::class, 'show'])->name('resep.show');
