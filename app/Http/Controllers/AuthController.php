<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ============================================
    // TAMPILKAN HALAMAN LOGIN
    // ============================================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ============================================
    // TAMPILKAN HALAMAN REGISTER
    // ============================================
    public function showRegister()
    {
        return view('auth.register');
    }

    // ============================================
    // PROSES REGISTER
    // ============================================
    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:5'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // ============================================
    // PROSES LOGIN
    // ============================================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 🔥 PRIORITAS 1:
            // Kembalikan ke halaman sebelumnya (misalnya /menu atau /cart/add)
            return redirect()->intended('/');

            // Jika intended tidak ada, fallback ke '/'
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah!'
        ]);
    }

    // ============================================
    // LOGOUT
    // ============================================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda sudah logout!');
    }
}
