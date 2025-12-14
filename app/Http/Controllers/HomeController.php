<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('category');

        if ($request->has('search') && $request->search != null) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->latest()->get();

        return view('welcome', compact('menus'));
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);

        return view('menus.showuser', compact('menu'));
    }
}