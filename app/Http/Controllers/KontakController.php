<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    // Menampilkan halaman contact
    public function index()
    {
        return view('landing.kontak');
    }
}

