<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class FoodzyController extends Controller
{
            public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->latest()->get();
        $cart = session()->get('cart', []);

        return view('landing.beranda', compact('menus', 'cart'));
    }

    public function orders()
    {
        $orders = Order::latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function addToCart(Request $request)
    {
        $id = $request->id;
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'qty' => 1,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request)
    {
        $id = $request->id;
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($request->action === 'plus') {
                $cart[$id]['qty']++;
            } elseif ($request->action === 'minus') {
                $cart[$id]['qty']--;
                if ($cart[$id]['qty'] <= 0) {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back();
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = 0;
        $summaryList = [];

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
            $summaryList[] = $item['name'] . ' (' . $item['qty'] . 'x)';
        }

        $delivery = $subtotal >= 50000 ? 0 : 10000;
        $total = $subtotal + $delivery;

        $order = Order::create([
            'order_code' => 'FDZ-' . rand(1000, 9999),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'items_summary' => implode(', ', $summaryList),
            'total_price' => $total,
            'payment_method' => $request->payment_method,
            'status' => 'Sedang Diantar',
        ]);

        session()->forget('cart');

        return redirect()->route('foodzy.index')->with('success', 'Pesanan ' . $order->order_code . ' berhasil dibuat!');
    }

    public function manageMenu()
    {
        $menu = Menu::latest()->get();
        return view('admin.menu', compact('menu'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string',
            'price' => 'required|integer|min:1000',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
        ]);

        Menu::create($request->all());

        return redirect()->route('menu.index')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function destroyMenu(Request $request)
    {
        Menu::findOrFail($request->id)->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function updateOrderStatus(Request $request)
    {
        $order = Order::findOrFail($request->id);
        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan ' . $order->order_code . ' diperbarui!');
    }
}
