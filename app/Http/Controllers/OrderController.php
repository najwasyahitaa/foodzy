<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('details', 'payment')
            ->latest()
            ->paginate(10);

        return view('landing.pesanan', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('details.menu', 'payment')
            ->findOrFail($id);

        return view('landing.detail-pesanan', compact('order'));
    }

    public function statusIndex()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('details', 'payment')
            ->latest()
            ->paginate(10);

        return view('landing.status-pesanan-index', compact('orders'));
    }

    public function status($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('details', 'payment')
            ->findOrFail($id);

        return view('landing.status-pesanan', compact('order'));
    }
}
