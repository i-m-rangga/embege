<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Daftar Modul Aktif
    |--------------------------------------------------------------------------
    |
    | Setiap modul dalam array ini akan didaftarkan service providernya
    | oleh AppServiceProvider. Urutan menentukan prioritas loading.
    |
    */

    'enabled' => [
        'Core',
        'Beranda',
        'Menu',
        'Resep',
        'Inventaris',
        'Dashboard',
        'Tentang',
        'Kontak',
        'Chat',
        'Admin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Namespace Modul
    |--------------------------------------------------------------------------
    */

    'namespace' => 'App\\Modules',

    /*
    |--------------------------------------------------------------------------
    | Path Modul
    |--------------------------------------------------------------------------
    */

    'path' => app_path('Modules'),

];
