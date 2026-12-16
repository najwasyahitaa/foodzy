<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;

class AdminDashboardController extends Controller
{

    public function notifications()
    {
        $query = Order::where('status', 'Menunggu Konfirmasi');

        $notificationCount = (clone $query)->count();

        $notifications = (clone $query)
            ->latest()
            ->take(10)
            ->get([
                'id',
                'order_code',
                'customer_name',
                'created_at'
            ]);

        return response()->json([
            'count' => $notificationCount,
            'notifications' => $notifications
        ]);
    }

    public function index()
    {
        // Data kartu dashboard
        $totalMenus = Menu::count();

        $totalOrders = Order::count();

        $totalCustomers = User::where('role', 'pelanggan')->count();

        $totalRevenue = Order::whereHas('payment', function ($query) {
            $query->where('status', 'Berhasil')
                ->whereNotNull('paid_at');
        })->sum('total_price');

        // Pesanan berhasil dan tidak berhasil
        $successfulOrders = Order::where('status', 'Pesanan Diterima')->count();

        $unsuccessfulOrders = Order::whereIn('status', [
            'Dibatalkan',
            'Gagal'
        ])->count();

        // Statistik pesanan berdasarkan periode
        $getStats = function ($start, $end) {
            $orders = Order::whereBetween('created_at', [$start, $end]);

            return [
                'total' => (clone $orders)->count(),

                'revenue' => Order::whereHas('payment', function ($query) use ($start, $end) {
                    $query->where('status', 'Berhasil')
                        ->whereNotNull('paid_at')
                        ->whereBetween('paid_at', [$start, $end]);
                })->sum('total_price'),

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

        // ------------------------------------------------------------
        // Grafik Aktivitas Pesanan
        // ------------------------------------------------------------
        $activityNow = now();

        // 1. Grafik Bulanan: tanggal 1 sampai akhir bulan
        $monthStart = $activityNow->copy()->startOfMonth();
        $daysInMonth = $monthStart->daysInMonth;

        $monthlyOrders = Order::query()
            ->selectRaw('DAY(created_at) as period, COUNT(*) as total')
            ->whereYear('created_at', $activityNow->year)
            ->whereMonth('created_at', $activityNow->month)
            ->groupBy('period')
            ->pluck('total', 'period');

        $monthlyLabels = [];
        $monthlyData = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $monthlyLabels[] = str_pad($day, 2, '0', STR_PAD_LEFT);
            $monthlyData[] = (int) $monthlyOrders->get($day, 0);
        }

        // 2. Grafik Mingguan: Senin sampai Minggu
        $weekStart = $activityNow->copy()->startOfWeek();

        $weeklyOrders = Order::query()
            ->selectRaw('DATE(created_at) as period, COUNT(*) as total')
            ->whereBetween('created_at', [
                $weekStart->copy()->startOfDay(),
                $weekStart->copy()->addDays(6)->endOfDay()
            ])
            ->groupBy('period')
            ->pluck('total', 'period');

        $weeklyLabels = [];
        $weeklyData = [];

        for ($day = 0; $day < 7; $day++) {
            $date = $weekStart->copy()->addDays($day);
            $weeklyLabels[] = $date->translatedFormat('D d');
            $weeklyData[] = (int) $weeklyOrders->get($date->toDateString(), 0);
        }

        // 3. Grafik Hari Ini: berdasarkan jam
        $hourlyOrders = Order::query()
            ->selectRaw('HOUR(created_at) as period, COUNT(*) as total')
            ->whereDate('created_at', $activityNow->toDateString())
            ->groupBy('period')
            ->pluck('total', 'period');

        $todayLabels = [];
        $todayData = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $todayLabels[] = sprintf('%02d.00', $hour);
            $todayData[] = (int) $hourlyOrders->get($hour, 0);
        }

        $activityCharts = [
            'bulanan' => [
                'labels' => $monthlyLabels,
                'data' => $monthlyData,
            ],
            'mingguan' => [
                'labels' => $weeklyLabels,
                'data' => $weeklyData,
            ],
            'harian' => [
                'labels' => $todayLabels,
                'data' => $todayData,
            ],
        ];

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalOrders',
            'totalCustomers',
            'totalRevenue',
            'successfulOrders',
            'unsuccessfulOrders',
            'periodStats',
            'pesananTerbaru',
            'trendingMenus',
            'activityCharts'
        ));
    }
}
