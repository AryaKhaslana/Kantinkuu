<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category; // Wajib import ini buat Dropdown
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->get(); // Ambil data menu + nama kategorinya
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $categories = Category::all(); // Ambil semua kategori buat isi dropdown
        return view('menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validasi gambar
        ]);

        // Proses Upload Gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-images', 'public');
        }

        Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'image' => $imagePath,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $categories = Category::all();
        return view('menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
        ]);

        $data = $request->all();

        // Cek kalau user upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada (Opsional, biar hemat storage)
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menu-images', 'public');
        }

        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diupdate!');
    }

    // Menampilkan detail menu
    public function show($id)
    {
        $menu = \App\Models\Menu::findOrFail($id); 
        
        return view('menus.show', compact('menu'));
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu dihapus!');
    }

    public function showUser($id)
    {
    $menu = \App\Models\Menu::findOrFail($id);
    
   
    return view('menus.showuser', compact('menu')); 
    }
}