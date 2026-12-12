<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function index()
    {
        $orders = Order::where('courier_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('courier.pesanan', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if ((int) $order->courier_id !== (int) Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        $request->validate([
            'status' => 'required|in:Sedang Diantar,Selesai',
        ]);

        if (
            $order->status === 'Diproses' &&
            $request->status === 'Sedang Diantar'
        ) {
            $order->update([
                'status' => 'Sedang Diantar',
            ]);
        } elseif (
            $order->status === 'Sedang Diantar' &&
            $request->status === 'Selesai'
        ) {
            $order->update([
                'status' => 'Selesai',
            ]);
        } else {
            return back()->with(
                'error',
                'Perubahan status pesanan tidak valid.'
            );
        }

        return back()->with(
            'success',
            'Status pengantaran berhasil diperbarui.'
        );
    }
}
