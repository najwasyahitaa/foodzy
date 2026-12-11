<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class LandingController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->take(8)->get();

        $categories = Menu::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        return view('landing.beranda', compact(
            'menus',
            'categories'
        ));
    }
}
