<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    function showLoginForm() {
        return view('login');
    }

    function showRegisterForm() {
        return view('register');
    }

    function authenticate(Request $request) {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validated)) {
            // Authentication passed...
            if (Auth::user()->is_admin == 1) {
                $request->session()->regenerate();
                return redirect()->intended('/admin');
            } else {
                $request->session()->regenerate();
                return redirect()->intended('/customer');
            }
        }
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function register(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'is_admin' => 0,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/customer');
    }
}
