<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    // Menampilkan halaman shopping cart
    public function index()
    {
        return view('landing.keranjang');
    }
}

