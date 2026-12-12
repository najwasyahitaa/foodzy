<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodController extends Controller
{
    // Menampilkan daftar menu dan pencarian
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $menus = $query->latest()->paginate(12)->withQueryString();

        $categories = Menu::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('landing.menu', compact('menus', 'categories'));
    }

    // Menampilkan menu berdasarkan kategori
    public function category($category)
    {
        $menus = Menu::where('category', $category)
            ->latest()
            ->paginate(12);

        $categories = Menu::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('landing.kategori', compact(
            'menus',
            'categories',
            'category'
        ));
    }
      
    // Menampilkan detail menu
    
public function show($id)
{
    $menu = Menu::with('reviews.user')->findOrFail($id);

    $reviewOrders = collect();

    if (Auth::check()) {
        $reviewOrders = Order::where('user_id', Auth::id())
            ->where('status', 'Selesai')
            ->whereHas('details', function ($query) use ($menu) {
                $query->where('menu_id', $menu->id);
            })
            ->whereDoesntHave('reviews', function ($query) use ($menu) {
                $query->where('user_id', Auth::id())
                    ->where('menu_id', $menu->id);
            })
            ->get();
    }

    return view('landing.detail-menu', [
        'menu' => $menu,
        'reviewOrders' => $reviewOrders,
    ]);
}


}
