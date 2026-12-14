<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman form Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses data Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek kecocokan email dan password di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
        return redirect()->route('produk.index');
        }

        // Jika salah, kembalikan ke login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman form Register
    public function showRegister()
    {
        return view('auth.register');
    }

        // Memproses pembuatan akun baru dengan pilihan Role & Whitelist Email Admin
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:user,admin',
            'password' => 'required|min:6|confirmed',
        ]);

        // Daftar email khusus yang diizinkan mendaftar sebagai Admin (Maksimal 3)
        $emailKhususAdmin = [
            'admin1@labtrack.id',
            'admin2@labtrack.id',
            'admin3@labtrack.id', // Ganti dengan email admin kamu yang sebenarnya
        ];

        if ($request->role === 'admin') {
            // 1. Cek apakah email ada di daftar khusus
            if (!in_array(strtolower($request->email), array_map('strtolower', $emailKhususAdmin))) {
                return back()->withErrors([
                    'email' => 'Email ini tidak terdaftar dalam daftar email khusus Admin. Silakan pilih role User.',
                ])->withInput();
            }

            // 2. Cek apakah kuota 3 Admin sudah penuh
            $jumlahAdmin = User::where('role', 'admin')->count();
            if ($jumlahAdmin >= 3) {
                return back()->withErrors([
                    'role' => 'Kuota maksimal 3 Admin sudah terpenuhi. Silakan daftar sebagai User.',
                ])->withInput();
            }
        }

        // Simpan user baru ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('produk.index');
    }


    // Proses Logout (Keluar)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
