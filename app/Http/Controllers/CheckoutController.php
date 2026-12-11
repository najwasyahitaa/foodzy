<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Cart::with('details.menu')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = $cart->details->sum(function ($detail) {
            return $detail->quantity * $detail->menu->price;
        });

        return view('landing.checkout', compact(
            'cart',
            'total'
        ));
    }

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|in:COD,Transfer',
        ]);

        $cart = Cart::with('details.menu')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Pastikan menu yang dipesan masih tersedia
        foreach ($cart->details as $detail) {
            if (!$detail->menu) {
                return back()->with('error', 'Ada makanan yang sudah tidak tersedia.');
            }
        }

        DB::transaction(function () use ($request, $cart) {

            $total = $cart->details->sum(function ($detail) {
                return $detail->quantity * $detail->menu->price;
            });

            $itemsSummary = $cart->details->map(function ($detail) {
                return $detail->menu->name
                    . ' x ' . $detail->quantity;
            })->implode(', ');

            // Membuat data pesanan
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_code' => 'FZ-' . strtoupper(Str::random(8)),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'items_summary' => $itemsSummary,
                'total_price' => $total,
                'payment_method' => $request->payment_method,
                'status' => 'Menunggu',
            ]);

            // Menyimpan rincian makanan
            foreach ($cart->details as $detail) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $detail->menu_id,
                    'menu_name' => $detail->menu->name,
                    'price' => $detail->menu->price,
                    'quantity' => $detail->quantity,
                    'subtotal' => $detail->quantity
                        * $detail->menu->price,
                ]);
            }

            // Membuat data pembayaran
            Payment::create([
                'order_id' => $order->id,
                'method' => $request->payment_method,
                'status' => $request->payment_method === 'COD'
                    ? 'Bayar Saat Pesanan Diterima'
                    : 'Menunggu Pembayaran',
            ]);

            // Mengosongkan keranjang setelah checkout
            $cart->details()->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}
