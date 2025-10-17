<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    // Method untuk menampilkan halaman login (Tugas no. 5.a)
    public function showLogin()
    {
        return view('Login');
    }

    // Method untuk memproses login (Tugas no. 5.b)
    public function login(Request $request)
    {
        // 8. Tambahin validasi biar ga kosong (Tugas no. 8)
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Daftar user pura-pura (variabel lokal sesuai tugas)
        $users = [
            'sidiq' => '123',
            'admin' => '1234',
        ];

        $username = $request->input('username');
        $password = $request->input('password');

        // 5.c. Cek kalo username ada dan passwordnya bener
        if (isset($users[$username]) && $users[$username] == $password) {
            // Kalo bener, redirect ke dashboard sambil bawa data username
            return redirect()->route('dashboard')->with('username', $username);
        }

        // 5.d. Kalo salah, balik lagi ke login sambil bawa pesan error
        return Redirect::back()->withErrors(['msg' => 'Username atau Password salah!']);
    }

    // Method buat nampilin dashboard setelah login
    public function dashboard()
    {
        // Cek dulu ada data username dari session apa ngga
        if (!session('username')) {
            return redirect()->route('login.show');
        }
        return view('Dashboard');
    }
}
