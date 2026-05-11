<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function inventaris()
    {
        return view('inventaris');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function menu()
    {
        return view('menu');
    }

    public function resep()
    {
        return view('resep');
    }

    public function tentang()
    {
        return view('tentang');
    }
}