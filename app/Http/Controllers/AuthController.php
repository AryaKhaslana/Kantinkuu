<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ambil nilai remember (checkbox). Akan true ketika checkbox dicentang.
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('/categories');
            } else {
                return redirect()->intended('/');
            }
        }

        return back()->with('error', 'Invalid email or password.');
    }

    // register
    public function showRegister()
    {
        return view('auth.register');
    }

    // 2. Proses Simpan User Baru
    public function register(Request $request)
    {
        // Validasi dulu biar datanya bener
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users', // Email gaboleh kembar
            'password' => 'required|min:6|confirmed' // Password minimal 6 & harus sama dengan konfirmasi
        ]);

        // Bikin user baru ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // PENTING: Password wajib di-hash/enkripsi
            'role' => 'siswa'
        ]);

        // Opsional: Langsung login-in user setelah daftar
        // if (Auth::attempt($request->only('email', 'password'))) {
        //     return redirect('/');
        // }

        // Atau lempar ke halaman login suruh login manual
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Handle the logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}