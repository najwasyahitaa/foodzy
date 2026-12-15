<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Data kartu dashboard
        $totalMenus = Menu::count();

        $totalOrders = Order::count();

        $totalCustomers = User::where('role', 'pelanggan')->count();

        $totalRevenue = Order::whereIn('status', [
            'Selesai',
            'Pesanan Diterima'
        ])->sum('total_price');

        // Pesanan berhasil dan tidak berhasil
        $successfulOrders = Order::where('status', 'Selesai')->count();

        $unsuccessfulOrders = Order::whereIn('status', [
            'Dibatalkan',
            'Gagal'
        ])->count();

        // Statistik pesanan berdasarkan periode
        $getStats = function ($start, $end) {
            $orders = Order::whereBetween('created_at', [$start, $end]);

            return [
                'total' => (clone $orders)->count(),

                'revenue' => (clone $orders)
                    ->whereIn('status', ['Selesai', 'Pesanan Diterima'])
                    ->sum('total_price'),

                'processing' => (clone $orders)
                    ->whereNotIn('status', ['Selesai', 'Dibatalkan', 'Gagal'])
                    ->count(),

                'completed' => (clone $orders)
                    ->where('status', 'Selesai')
                    ->count(),

                'cancelled' => (clone $orders)
                    ->whereIn('status', ['Dibatalkan', 'Gagal'])
                    ->count(),
            ];
        };

        $periodStats = [
            'monthly' => $getStats(
                now()->startOfMonth(),
                now()->endOfMonth()
            ),

            'weekly' => $getStats(
                now()->startOfWeek(),
                now()->endOfWeek()
            ),

            'today' => $getStats(
                now()->startOfDay(),
                now()->endOfDay()
            ),
        ];

        // Pesanan terbaru
        $pesananTerbaru = Order::latest()
            ->take(5)
            ->get();

        // Menu paling banyak terjual
        $trendingMenus = OrderDetail::leftJoin(
                'menu',
                'order_details.menu_id',
                '=',
                'menu.id'
            )
            ->selectRaw('
                order_details.menu_id,
                COALESCE(menu.name, order_details.menu_name) as name,
                COALESCE(menu.price, order_details.price) as price,
                menu.image,
                SUM(order_details.quantity) as total_terjual
            ')
            ->groupBy(
                'order_details.menu_id',
                'menu.name',
                'menu.price',
                'menu.image',
                'order_details.menu_name',
                'order_details.price'
            )
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalOrders',
            'totalCustomers',
            'totalRevenue',
            'successfulOrders',
            'unsuccessfulOrders',
            'periodStats',
            'pesananTerbaru',
            'trendingMenus'
        ));
    }
}
