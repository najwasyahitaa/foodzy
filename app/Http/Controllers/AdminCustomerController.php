<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCustomerController extends Controller
{
    // Data pelanggan dirangkum dari informasi pelanggan pada tabel orders.
    public function index(Request $request)
    {
        $query = Order::query()
            ->select('customer_name', 'customer_phone', 'customer_address')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total_price) as total_spent')
            ->selectRaw('MAX(created_at) as last_order_at')
            ->groupBy('customer_name', 'customer_phone', 'customer_address')
            ->orderByDesc(DB::raw('MAX(created_at)'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(10)->withQueryString();
        return view('admin.pelanggan', compact('customers'));
    }
}
