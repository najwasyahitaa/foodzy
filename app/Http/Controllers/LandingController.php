<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class LandingController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->take(8)->get();

        return view('landing.beranda', compact('menus'));
    }
}