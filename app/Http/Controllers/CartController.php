<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Mengambil atau membuat keranjang pelanggan
    private function getCart()
    {
        return Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);
    }

    // Menampilkan keranjang
    public function index()
    {
        $cart = $this->getCart();

        $cart->load('details.menu');

        $total = $cart->details->sum(function ($detail) {
            return $detail->quantity * $detail->menu->price;
        });

        return view('landing.keranjang', compact(
            'cart',
            'total'
        ));
    }

    // Menambahkan makanan ke keranjang
    public function add(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        $menu = Menu::findOrFail($id);

        $quantity = (int) $request->input('quantity', 1);

        $cart = $this->getCart();

        $detail = CartDetail::firstOrNew([
            'cart_id' => $cart->id,
            'menu_id' => $menu->id,
        ]);

        $detail->quantity = ($detail->exists ? $detail->quantity : 0)
            + $quantity;

        $detail->save();

        return redirect()->route('cart')
            ->with('success', 'Makanan berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah makanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart();

        $detail = CartDetail::where('cart_id', $cart->id)
            ->findOrFail($id);

        $detail->update([
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('cart')
            ->with('success', 'Jumlah makanan berhasil diperbarui.');
    }

    // Menghapus makanan dari keranjang
    public function remove($id)
    {
        $cart = $this->getCart();

        CartDetail::where('cart_id', $cart->id)
            ->findOrFail($id)
            ->delete();

        return redirect()->route('cart')
            ->with('success', 'Makanan berhasil dihapus dari keranjang.');
    }
}
