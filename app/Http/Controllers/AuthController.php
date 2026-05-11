<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:4'],
        ]);

        $request->session()->put('hotel_user', [
            'name' => ucfirst(strtok($credentials['email'], '@')),
            'email' => $credentials['email'],
        ]);

        return redirect()->route('produk.index')->with('success', 'Login berhasil. Berikut halaman kamar yang siap dipilih.');
    }

    public function register(Request $request)
    {
        $user = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:4'],
        ]);

        $request->session()->put('hotel_user', [
            'name' => $user['name'],
            'email' => $user['email'],
        ]);

        return redirect()->route('produk.index')->with('success', 'Pendaftaran berhasil. Silakan pilih kamar yang sesuai.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('hotel_user');

        return redirect()->route('home')->with('success', 'Anda sudah keluar dari akun tamu.');
    }
}
