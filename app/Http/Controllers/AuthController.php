<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            logActivity("Login berhasil: ".Auth::user()->username);
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($role === 'kasir') {
                return redirect()->intended('/kasir/dashboard');
            } elseif ($role === 'owner') {
                return redirect()->intended('/owner/dashboard');
            }
        }

        return back()->withErrors([
            'loginError' => 'Username atau password salah',
        ]);
    }

    public function logout(Request $request)
    {
        logActivity("Logout: ".Auth::user()->username);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
