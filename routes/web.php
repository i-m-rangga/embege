<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — MBG Insights Hub
|--------------------------------------------------------------------------
| Aggregates semua module routes.
| Setiap modul mendaftarkan route-nya di file routes.php masing-masing.
*/

require base_path('app/Modules/Beranda/routes.php');
require base_path('app/Modules/Menu/routes.php');
require base_path('app/Modules/Resep/routes.php');
require base_path('app/Modules/Inventaris/routes.php');
require base_path('app/Modules/Dashboard/routes.php');
require base_path('app/Modules/Tentang/routes.php');
require base_path('app/Modules/Kontak/routes.php');
require base_path('app/Modules/Chat/routes.php');