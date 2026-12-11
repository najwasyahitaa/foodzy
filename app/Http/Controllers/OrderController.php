<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('details', 'payment')
            ->latest()
            ->paginate(10);

        return view('landing.pesanan', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('details.menu', 'payment')
            ->findOrFail($id);

        return view('landing.detail-pesanan', compact('order'));
    }
}
