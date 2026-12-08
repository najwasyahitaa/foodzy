<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan halaman shop
    public function index()
    {
        return view('landing.menu');
    }
}

