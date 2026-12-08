<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Menampilkan halaman faq
    public function index()
    {
        return view('landing.faq');
    }
}

