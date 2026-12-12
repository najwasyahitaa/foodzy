<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Order::query();
        if (!empty($validated['start_date'])) {
            $query->whereDate('created_at', '>=', $validated['start_date']);
        }
        if (!empty($validated['end_date'])) {
            $query->whereDate('created_at', '<=', $validated['end_date']);
        }

        $orders = (clone $query)->latest()->paginate(10)->withQueryString();
        $totalOrders = (clone $query)->count();
        $totalRevenue = (clone $query)->whereIn('status', ['Selesai', 'Pesanan Diterima'])->sum('total_price');
        $completedOrders = (clone $query)->whereIn('status', ['Selesai', 'Pesanan Diterima'])->count();
        $pendingOrders = (clone $query)->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])->count();

        return view('admin.laporan', compact(
            'orders', 'totalOrders', 'totalRevenue', 'completedOrders', 'pendingOrders'
        ));
    }
}
