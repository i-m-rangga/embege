<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        // Perintah ini akan memanggil file beranda.blade.php yang kita buat tadi
        return view('beranda'); 
    }
}