<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $orderId)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('status', 'Selesai')
            ->findOrFail($orderId);

        // Pastikan makanan memang terdapat dalam pesanan
        $menuExists = $order->details()
            ->where('menu_id', $request->menu_id)
            ->exists();

        if (!$menuExists) {
            return back()->with('error', 'Makanan tidak ditemukan dalam pesanan.');
        }

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'menu_id' => $request->menu_id,
            ],
            [
                'order_id' => $order->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Terima kasih, ulasan berhasil disimpan.');
    }
}
