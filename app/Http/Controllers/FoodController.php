<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    // Halaman beranda
    public function home()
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

    // Menampilkan semua menu dan pencarian
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $menus = $query->latest()->paginate(12);

        $categories = Menu::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        return view('landing.menu', compact(
            'menus',
            'categories'
        ));
    }

    // Menampilkan menu berdasarkan kategori
    public function category($category)
    {
        $menus = Menu::where('category', $category)
            ->latest()
            ->paginate(12);

        $categories = Menu::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');

        return view('landing.kategori', compact(
            'menus',
            'categories',
            'category'
        ));
    }

    // Detail makanan
    public function show($id)
    {
        $menu = Menu::with('reviews.user')->findOrFail($id);

        return view('landing.detail-menu', compact('menu'));
    }
}
