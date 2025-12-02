<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ← TAMBAH INI

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login'); // view halaman login kamu
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Coba login
        if (Auth::attempt($request->only('email', 'password'))) {


            $role = Auth::user()->role;


            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'user') {
                return redirect()->route('home');
            }

            // kalau role tidak dikenal
            Auth::logout();
            return back()->withErrors(['role' => 'Role tidak dikenali']);
        }

        return back()->withErrors(['login' => 'Email atau password salah']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
