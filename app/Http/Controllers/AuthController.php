<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function showlogin()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required',
    ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

        if (Auth::user()->role == 'manager') {
            return redirect()->route('manager.dashboard');
        }

        if (Auth::user()->role == 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        Auth::logout();

        return back()->withErrors([
            'email' => 'Akun tidak dikenali.',
        ]);
        }
    
        return back()->withErrors([
            'email' => 'Akun tidak dikenali.',
        ])->onlyInput('email');
    }   

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}