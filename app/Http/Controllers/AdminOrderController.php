<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('courier')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $couriers = User::where('role', 'kurir')->get();

        return view('admin.pesanan', compact('orders', 'couriers'));
    }

    public function show(Order $order)
    {
        return view('admin.detailpesanan', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Diproses,Sedang Diantar,Selesai,Dibatalkan',
        ]);

        $order->update($validated);

        return redirect()->back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }

    public function assignCourier(Request $request, Order $order)
    {
        $validated = $request->validate([
            'courier_id' => 'required|exists:users,id',
        ]);

        $courier = User::where('id', $validated['courier_id'])
            ->where('role', 'kurir')
            ->first();

        if (!$courier) {
            return back()->with('error', 'Akun yang dipilih bukan kurir.');
        }

        $order->update([
            'courier_id' => $courier->id,
            'status' => in_array($order->status, ['Menunggu Konfirmasi', 'Menunggu Pembayaran'], true)
                ? 'Sedang Disiapkan'
                : $order->status,
        ]);

        return back()->with('success', 'Kurir berhasil ditugaskan.');
    }

    public function storeCourier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Email sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'kurir',
        ]);

        return back()->with('success', 'Akun kurir berhasil dibuat. Kurir sekarang bisa login.');
    }

}
