<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Menampilkan halaman blog
    public function index()
    {
        return view('landing.blog');
    }

    // Menampilkan halaman blog details
    public function details()
    {
        return view('landing.detail-blog');
    }
}

