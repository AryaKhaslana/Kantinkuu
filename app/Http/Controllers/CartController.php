<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. Simpan ke Keranjang
    public function store(Request $request)
    {
        // Pastikan user login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Cart::create([
            'user_id' => Auth::id(), // Ambil ID user yang login
            'menu_id' => $request->menu_id,
            'quantity' => $request->quantity
        ]);

        return redirect()->route('cart.index')->with('success', 'Berhasil masuk keranjang!');
    }

    // 2. Liat Isi Keranjang
    public function index()
    {
        // Ambil keranjang milik user yang SEDANG LOGIN saja
        $carts = Cart::where('user_id', Auth::id())->with('menu')->get();
        return view('cart.index', compact('carts'));
    }

    // 3. Hapus Item (Opsional, buat tombol hapus)
    public function destroy($id)
    {
        Cart::destroy($id);
        return back()->with('success', 'Item dihapus!');
    }

    // 4. Checkout (Pura-pura bayar & hapus keranjang)
    public function checkout()
    {
        // Kosongkan keranjang user
        Cart::where('user_id', Auth::id())->delete();
        
        return redirect()->route('welcome')->with('success', 'Pesanan Diterima! Silakan bayar di kasir.');
    }
}