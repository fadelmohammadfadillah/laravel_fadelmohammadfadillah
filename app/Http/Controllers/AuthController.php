<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        // Debugging: cek apakah password cocok
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username' => 'Password salah.']);
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.hospital.index')->with('success', 'Login berhasil sebagai Admin!');
        }

        return back()->withErrors(['username' => 'Autentikasi gagal.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
