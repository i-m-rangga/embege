<?php

use App\Modules\Tentang\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;

Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
