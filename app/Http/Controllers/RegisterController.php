<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // Menampilkan halaman register
    public function index()
    {
        return view('landing.register');
    }
}

