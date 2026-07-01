<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        // 1. Validasi Input Form
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cari data langsung ke tabel users (Bypass Model Eloquent)
        $userObj = DB::table('users')->where('email', $request->email)->first();

        if ($userObj) {
            // 3. Cek Password: Cocokkan isi input dengan hash di DB
            if (Hash::check($request->password, $userObj->password)) {
                
                // Daftarkan ke Session Auth Laravel agar dianggap sah login
                Auth::loginUsingId($userObj->id);
                $request->session()->regenerate();

                // 4. Cek ROLE (Menggunakan nama kolom 'ROLE' kapital sesuai phpMyAdmin kamu)
                $userRole = $userObj->ROLE ?? $userObj->role ?? 'pembeli';

                if (strtolower($userRole) === 'admin') {
                    return redirect()->intended('/'); // Admin lempar ke Dashboard Utama
                } else {
                    return redirect()->intended('katalog'); // Pembeli lempar ke Katalog Belanja
                }
            }
        }

        // Jika tidak lolos verifikasi
        return back()->with('error', 'Email atau password salah, Boy!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}