<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('landing.login');
    }
}

