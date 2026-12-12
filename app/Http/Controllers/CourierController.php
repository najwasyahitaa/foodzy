<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function index()
    {
        $base = Order::where('courier_id', Auth::id());
        $totalOrders = (clone $base)->count();
        $readyOrders = (clone $base)->whereIn('status', ['Diproses', 'Sedang Disiapkan'])->count();
        $deliveryOrders = (clone $base)->where('status', 'Dalam Perjalanan')->count();
        $completedOrders = (clone $base)->where('status', 'Pesanan Diterima')->count();

        $orders = (clone $base)->latest()->paginate(10);

        return view('admin.courier.dashboard', compact(
            'orders', 'totalOrders', 'readyOrders', 'deliveryOrders', 'completedOrders'
        ));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless((int) $order->courier_id === (int) Auth::id(), 403,
            'Kamu tidak memiliki akses ke pesanan ini.');

        $validated = $request->validate([
            'status' => 'required|in:Dalam Perjalanan,Pesanan Diterima',
        ]);

        $allowed = [
            'Diproses' => 'Dalam Perjalanan',
            'Sedang Disiapkan' => 'Dalam Perjalanan',
            'Dalam Perjalanan' => 'Pesanan Diterima',
        ];

        if (($allowed[$order->status] ?? null) !== $validated['status']) {
            return back()->with('error', 'Perubahan status pesanan tidak valid.');
        }

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pengantaran berhasil diperbarui.');
    }
}
