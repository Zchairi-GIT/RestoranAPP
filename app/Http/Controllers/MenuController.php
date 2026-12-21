<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();
        
        if ($search = $request->search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }
        
        $menus = $query->latest()->get();
        // Map fields for view
        $menus->map(function ($item) {
            $item->id_menu = $item->id;
            $item->nama_menu = $item->name;
            $item->foto = $item->image;
            $item->kategori_menu = $item->category;
            $item->harga = $item->price;
            $item->stok = $item->stock;
            return $item;
        });

        // The view expects $Menu variable
        $Menu = $menus;
        return view('admin.menu.index', compact('Menu'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'default_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = Storage::url($request->file('image')->store('menu', 'public'));
        }

        Menu::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'default_stock' => $validated['default_stock'] ?? 0,
            'stock' => $validated['default_stock'] ?? 0, // Inisialisasi stok awal sama dengan default
            'image' => $imagePath,
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'default_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            $imagePath = Storage::url($request->file('image')->store('menu', 'public'));
        }

        $newDefaultStock = $validated['default_stock'] ?? 0;
        $diff = $newDefaultStock - $menu->default_stock;
        $newStock = max(0, $menu->stock + $diff);

        $menu->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'default_stock' => $newDefaultStock,
            'stock' => $newStock,
            'image' => $imagePath,
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}
