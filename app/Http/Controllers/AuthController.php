<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('phone', 'password'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') return redirect()->route('admin.dashboard');
            if (Auth::user()->role === 'owner') return redirect()->route('owner.dashboard');
            return redirect()->route('member.dashboard');
        }

        return back()->withErrors(['phone' => 'Wrong phone or password']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
