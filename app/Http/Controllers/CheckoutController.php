<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Menampilkan halaman check out
    public function index()
    {
        return view('landing.checkout');
    }
}

