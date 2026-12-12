<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'menu'])
            ->latest()
            ->paginate(10);

        return view('landing.ulasan', compact('reviews'));
    }

    public function store(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['Selesai', 'Pesanan Diterima'])
            ->whereHas('details', function ($query) use ($menu) {
                $query->where('menu_id', $menu->id);
            })
            ->firstOrFail();

        $alreadyReviewed = Review::where('user_id', Auth::id())
            ->where('menu_id', $menu->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk menu ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'menu_id' => $menu->id,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim.');
    }
}
