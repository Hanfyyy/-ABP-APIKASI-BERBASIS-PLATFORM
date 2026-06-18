<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Menampilkan halaman login
    public function login() {
        return view('login');
    }

    // 2. Memproses data login
    public function auth(Request $request) {
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            return redirect('/home');
        }
        
        return redirect('/login')->with('error', 'Email / password salah');
    }

    // 3. Menampilkan halaman registrasi
    public function registration() {
        return view('registration');
    }

    // 4. Memproses data registrasi
    public function register(Request $request) {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        return redirect('/registration')->with('success', 'Registrasi berhasil');
    }

    // 5. Menampilkan halaman home
    public function home() {
        if (!Auth::check()) {
            return redirect('/login');
        }
        return view('home');
    }

    // 6. Memproses logout
    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}