<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class AdminCategoryController extends Controller
{
    // Kategori saat ini disimpan sebagai kolom teks pada tabel menu.
    // Halaman ini menampilkan daftar kategori yang sudah digunakan.
    public function index()
    {
        $categories = Menu::query()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $categoryCounts = Menu::query()
            ->select('category')
            ->selectRaw('COUNT(*) as total_menu')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('admin.kategori', compact('categories', 'categoryCounts'));
    }
}
