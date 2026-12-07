<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    // Belum ada tabel pembayaran terpisah; ringkasan memakai data di tabel orders.
    public function index(Request $request)
    {
        $query = Order::query()->latest();

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->paginate(10)->withQueryString();
        $paymentSummary = Order::query()
            ->select('payment_method')
            ->selectRaw('COUNT(*) as total_transactions')
            ->selectRaw('SUM(total_price) as total_amount')
            ->groupBy('payment_method')
            ->get();

        return view('admin.pembayaran', compact('payments', 'paymentSummary'));
    }
}
