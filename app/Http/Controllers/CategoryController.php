<?php

namespace App\Http\Controllers;

use App\Models\Category; // WAJIB: Jangan lupa import Model ini
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Nampilin daftar jenis makanan
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // 2. Buka halaman form tambah
    public function create()
    {
        return view('categories.create');
    }

    // 3. Proses simpan ke database
    public function store(Request $request)
    {
        // Validasi simpel aja
        $request->validate([
            'name' => 'required',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Jenis makanan berhasil dibuat!');
    }

    // 4. Buka halaman form edit (bawa data lama)
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // 5. Proses update data
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Jenis makanan berhasil diupdate!');
    }

    public function show($id)
    {
        // Ambil kategori berdasarkan ID
        $category = \App\Models\Category::findOrFail($id);

        return view('categories.show', compact('category'));
    }

    // 6. Proses hapus
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Jenis makanan dihapus!');
    }
}