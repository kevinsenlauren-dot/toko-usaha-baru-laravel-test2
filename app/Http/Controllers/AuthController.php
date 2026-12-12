<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;
use App\Models\SesiLogin;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (SesiLogin::sudahLogin()) {
            return redirect()->route(SesiLogin::ruteDashboard());
        }

        return view('login');
    }

    // Memproses form login (FR-01)
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = Pengguna::where('username', $request->username)
                        ->where('status_aktif', 1)
                        ->first();

        $valid = false;

        if ($user) {
            $tersimpan = (string) $user->kata_sandi;

            if (str_starts_with($tersimpan, '$2y$')) {
                // Kata sandi sudah terenkripsi (bcrypt)
                $valid = Hash::check($request->password, $tersimpan);
            } else {
                // Data lama masih teks biasa: cocokkan, lalu enkripsi otomatis (NFR-01)
                $valid = hash_equals($tersimpan, (string) $request->password);
                if ($valid) {
                    $user->kata_sandi = Hash::make($request->password);
                    $user->save();
                }
            }
        }

        if ($valid) {
            SesiLogin::mulai($user);

            return redirect()
                ->route(SesiLogin::ruteDashboard())
                ->with('success', 'Login berhasil. Selamat datang, ' . $user->nama_lengkap . '!');
        }

        return back()->with('error', 'Username atau password salah, atau akun tidak aktif!');
    }

    // Logout (FR-02)
    public function logout()
    {
        SesiLogin::akhiri();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
