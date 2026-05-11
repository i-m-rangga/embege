<?php

use App\Modules\Inventaris\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
