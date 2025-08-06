<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login sayfasını göster
    public function showLogin()
    {
        return view('auth.login');
    }

    // Login işlemi
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Auth facade kullanılıyor
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Rol bazlı yönlendirme
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard'); 
            } else {
                return redirect()->route('products.index'); 
            }
        }

        return back()->withErrors([
            'email' => 'Bilgiler hatalı.',
        ]);
    }

    // Register sayfasını göster
    public function showRegister()
    {
        return view('auth.register');
    }

    // Kayıt işlemi
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:2',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user); 

        // Rol kontrolü yap ve yönlendir
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('products.index');
        }
    }

    // Logout işlemi
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}