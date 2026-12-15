<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menuMakanan = Menu::whereRaw('LOWER(category) = ?', ['makanan'])
            ->orderBy('name')
            ->get();

        $menuMinuman = Menu::whereRaw('LOWER(category) = ?', ['minuman'])
            ->orderBy('name')
            ->get();

        $menuDessert = Menu::whereRaw('LOWER(category) = ?', ['dessert'])
            ->orderBy('name')
            ->get();

        return view('admin.menu', compact(
            'menuMakanan',
            'menuMinuman',
            'menuDessert'
        ));
    }

    public function create()
    {
        return redirect()->route('admin.menu.index')
            ->with('open_form', true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:makanan,minuman,dessert',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu-edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:makanan,minuman,dessert',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

            // Hapus gambar lama jika merupakan file lokal
            if (
                $menu->image &&
                !str_starts_with($menu->image, 'http')
            ) {
                Storage::disk('public')->delete($menu->image);
            }

            // Simpan gambar baru
            $validated['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        // Hapus gambar lokal jika ada
        if (
            $menu->image &&
            !str_starts_with($menu->image, 'http')
        ) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}