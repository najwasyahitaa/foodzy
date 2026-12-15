<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kategori menu yang tersedia
        $categories = Menu::query()
            ->whereNotNull('category')
            ->whereRaw("TRIM(category) != ''")
            ->selectRaw('MIN(TRIM(category)) as category')
            ->groupByRaw('LOWER(TRIM(category))')
            ->pluck('category');

        // Ambil daftar menu
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereRaw('LOWER(TRIM(category)) = ?', [
                strtolower(trim($request->category))
            ]);
        }

        $menus = $query->latest()->paginate(12)->withQueryString();

        return view('landing.menu', compact('menus', 'categories'));
    }

    public function category($category)
    {
        $menus = Menu::whereRaw('LOWER(TRIM(category)) = ?', [
            strtolower(trim($category))
        ])
        ->latest()
        ->paginate(12);

        $categories = Menu::query()
            ->whereNotNull('category')
            ->whereRaw("TRIM(category) != ''")
            ->selectRaw('MIN(TRIM(category)) as category')
            ->groupByRaw('LOWER(TRIM(category))')
            ->pluck('category');

        return view('landing.kategori', compact(
            'menus',
            'categories',
            'category'
        ));
    }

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
