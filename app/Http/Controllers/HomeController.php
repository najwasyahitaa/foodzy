<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan halaman index
    public function index()
    {
        return view('landing.beranda');
    }
}

