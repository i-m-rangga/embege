<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MBG Insights Hub Configuration
    |--------------------------------------------------------------------------
    */

    'app_name' => 'MBG Insights Hub',

    /*
    |--------------------------------------------------------------------------
    | Admin Email
    |--------------------------------------------------------------------------
    | Email utama untuk menerima notifikasi dari sistem (contact form, dll).
    */

    'admin_email' => env('MBG_ADMIN_EMAIL', 'admin@mbg.id'),

    /*
    |--------------------------------------------------------------------------
    | Low Stock Alert Email
    |--------------------------------------------------------------------------
    | Email untuk menerima alert stok rendah dari inventaris.
    */

    'low_stock_email' => env('MBG_LOW_STOCK_EMAIL', 'dapur@mbg.id'),

    /*
    |--------------------------------------------------------------------------
    | Google AI Studio (Gemini)
    |--------------------------------------------------------------------------
    | API key untuk chatbot AI. Dapatkan di https://aistudio.google.com/apikey
    */

    'google_ai_api_key' => env('GOOGLE_AI_API_KEY', ''),
    'google_ai_model'   => env('GOOGLE_AI_MODEL', 'gemini-3-flash-preview'),

];
