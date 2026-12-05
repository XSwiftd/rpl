<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_pemilik' => ['required', 'string', 'max:100'],
            'nama_toko' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:4', 'max:50', 'unique:toko,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.min' => 'Username minimal 4 karakter.',
            'username.unique' => 'Username sudah digunakan, silakan pilih username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $toko = Toko::create([
            'nama_pemilik' => $validated['nama_pemilik'],
            'nama_toko' => $validated['nama_toko'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($toko);
        $request->session()->regenerate();
        $request->session()->put('last_activity', time());

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di WarungKu, ' . $toko->nama_pemilik . '.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Kunci pembatasan percobaan berdasarkan kombinasi username dan alamat IP
        $throttleKey = Str::transliterate(Str::lower($request->input('username')) . '|' . $request->ip());

        // Cek apakah sudah gagal login 5 kali berturut-turut
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detikTersisa = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->with('error', "Terlalu banyak percobaan login gagal (maksimal 5 kali). Silakan coba lagi dalam {$detikTersisa} detik.");
        }

        if (! Auth::attempt($credentials)) {
            // Catat 1 kegagalan dengan masa kunci 60 detik
            RateLimiter::hit($throttleKey, 60);
            $sisaPercobaan = max(0, 5 - RateLimiter::attempts($throttleKey));

            $pesanError = $sisaPercobaan > 0
                ? "Username atau password salah. Sisa percobaan login: {$sisaPercobaan} kali."
                : "Username atau password salah. Akses login dibatasi sementara selama 60 detik karena 5 kali gagal.";

            return back()
                ->withInput($request->only('username'))
                ->with('error', $pesanError);
        }

        // Login berhasil: bersihkan catatan gagal & perbarui session ID
        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put('last_activity', time());

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Berhasil masuk ke ' . Auth::user()->nama_toko . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar dari aplikasi.');
    }
}