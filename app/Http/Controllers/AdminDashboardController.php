<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalPesanan = Order::count();

        $totalPendapatan = Order::whereIn('status', ['Selesai', 'Pesanan Diterima'])
            ->sum('total_price');

        $pesananTerbaru = Order::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPesanan',
            'totalPendapatan',
            'pesananTerbaru'
        ));
    }
}