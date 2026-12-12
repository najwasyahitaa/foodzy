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
            ->firstOrCreate([
                'user_id' => Auth::id(),
            ]);

        $cart->load('details.menu');

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart.index')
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
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|in:COD,Transfer Bank,E-Wallet',
        ]);

        $cart = Cart::with('details.menu')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        foreach ($cart->details as $detail) {
            if (!$detail->menu) {
                return redirect()->route('cart.index')
                    ->with('error', 'Ada menu yang sudah tidak tersedia.');
            }
        }

        DB::transaction(function () use ($validated, $cart) {

            $total = $cart->details->sum(function ($detail) {
                return $detail->quantity * $detail->menu->price;
            });

            $itemsSummary = $cart->details->map(function ($detail) {
                return $detail->menu->name
                    . ' x ' . $detail->quantity;
            })->implode(', ');

            // Membuat pesanan
            $order = Order::create([
                'user_id' => Auth::id(),
                'courier_id' => null,
                'order_code' => 'FZ-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'items_summary' => $itemsSummary,
                'total_price' => $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'Menunggu Konfirmasi',
            ]);

            // Menyimpan detail pesanan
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

            // Membuat pembayaran
            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'status' => $validated['payment_method'] === 'COD'
                    ? 'Bayar Saat Diterima'
                    : 'Menunggu Pembayaran',
            ]);

            // Mengosongkan keranjang
            $cart->details()->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}
