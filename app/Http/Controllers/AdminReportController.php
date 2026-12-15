<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal laporan
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Query utama pesanan
        $query = Order::query();

        if (!empty($validated['start_date'])) {
            $query->whereDate('created_at', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('created_at', '<=', $validated['end_date']);
        }

        // Data pesanan
        $orders = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan pesanan
        $totalOrders = (clone $query)->count();

        $totalRevenue = (clone $query)
            ->whereIn('status', ['Selesai', 'Pesanan Diterima'])
            ->sum('total_price');

        $completedOrders = (clone $query)
            ->whereIn('status', ['Selesai', 'Pesanan Diterima'])
            ->count();

        $pendingOrders = (clone $query)
            ->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])
            ->count();

        // Query penjualan yang sudah selesai
        $salesQuery = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('menu', 'menu.id', '=', 'order_details.menu_id')
            ->whereIn('orders.status', ['Selesai', 'Pesanan Diterima']);

        if (!empty($validated['start_date'])) {
            $salesQuery->whereDate('orders.created_at', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $salesQuery->whereDate('orders.created_at', '<=', $validated['end_date']);
        }

        // Menu terlaris berdasarkan jumlah yang benar-benar terjual
        $menuTerlaris = (clone $salesQuery)
            ->select(
                'order_details.menu_name',
                'menu.category',
                DB::raw('SUM(order_details.quantity) as total_terjual'),
                DB::raw('SUM(order_details.subtotal) as total_pendapatan')
            )
            ->groupBy('order_details.menu_name', 'menu.category')
            ->orderByDesc('total_terjual')
            ->get();

        // Menu terlaris bulan berjalan
        $menuTerlarisBulanan = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('menu', 'menu.id', '=', 'order_details.menu_id')
            ->whereIn('orders.status', ['Selesai', 'Pesanan Diterima'])
            ->whereBetween('orders.created_at', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            ->select(
                'order_details.menu_name',
                'menu.category',
                DB::raw('SUM(order_details.quantity) as total_terjual'),
                DB::raw('SUM(order_details.subtotal) as total_pendapatan')
            )
            ->groupBy('order_details.menu_name', 'menu.category')
            ->orderByDesc('total_terjual')
            ->get();

        // Menu terlaris minggu berjalan
        $menuTerlarisMingguan = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('menu', 'menu.id', '=', 'order_details.menu_id')
            ->whereIn('orders.status', ['Selesai', 'Pesanan Diterima'])
            ->whereBetween('orders.created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->select(
                'order_details.menu_name',
                'menu.category',
                DB::raw('SUM(order_details.quantity) as total_terjual'),
                DB::raw('SUM(order_details.subtotal) as total_pendapatan')
            )
            ->groupBy('order_details.menu_name', 'menu.category')
            ->orderByDesc('total_terjual')
            ->get();

        // Menu terlaris hari ini
        $menuTerlarisHariIni = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('menu', 'menu.id', '=', 'order_details.menu_id')
            ->whereIn('orders.status', ['Selesai', 'Pesanan Diterima'])
            ->whereDate('orders.created_at', today())
            ->select(
                'order_details.menu_name',
                'menu.category',
                DB::raw('SUM(order_details.quantity) as total_terjual'),
                DB::raw('SUM(order_details.subtotal) as total_pendapatan')
            )
            ->groupBy('order_details.menu_name', 'menu.category')
            ->orderByDesc('total_terjual')
            ->get();

        // Total seluruh item yang terjual
        $totalItemTerjual = (clone $salesQuery)
            ->sum('order_details.quantity');

        // Data penjualan harian untuk grafik
        $penjualanHarian = (clone $salesQuery)
            ->select(
                DB::raw('DATE(orders.created_at) as tanggal'),
                DB::raw('SUM(order_details.subtotal) as pendapatan'),
                DB::raw('SUM(order_details.quantity) as jumlah_item')
            )
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('tanggal')
            ->get();

        // Data kategori menu yang benar-benar terjual
        $kategoriTerjual = (clone $salesQuery)
            ->select(
                'menu.category',
                DB::raw('SUM(order_details.quantity) as total_terjual')
            )
            ->whereNotNull('menu.category')
            ->groupBy('menu.category')
            ->orderByDesc('total_terjual')
            ->get();

        // Rata-rata nilai pesanan yang selesai
        $rataRataPesanan = $completedOrders > 0
            ? $totalRevenue / $completedOrders
            : 0;

        return view('admin.laporan', compact(
            'orders',
            'totalOrders',
            'totalRevenue',
            'completedOrders',
            'pendingOrders',
            'menuTerlaris',
            'menuTerlarisBulanan',
            'menuTerlarisMingguan',
            'menuTerlarisHariIni',
            'totalItemTerjual',
            'penjualanHarian',
            'kategoriTerjual',
            'rataRataPesanan'
        ));
    }
}
