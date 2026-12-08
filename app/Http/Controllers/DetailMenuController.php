<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetailMenuController extends Controller
{
    // Menampilkan halaman product
    public function index()
    {
        return view('landing.detail-menu');
    }
}

