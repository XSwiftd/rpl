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
            'username' => [
                'required',
                'string',
                'min:5',
                'max:30',
                'regex:/^[a-z0-9]+$/',
                'unique:toko,username',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-zA-Z])(?=.*[0-9]).+$/',
                'confirmed',
            ],
        ], [
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'nama_pemilik.max' => 'Nama pemilik maksimal 100 karakter.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'nama_toko.max' => 'Nama toko maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 5 karakter.',
            'username.max' => 'Username maksimal 30 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf kecil (a-z) dan angka (0-9) tanpa spasi atau simbol.',
            'username.unique' => 'Username sudah digunakan, silakan pilih username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung kombinasi huruf dan angka.',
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

        $throttleKey = Str::transliterate(Str::lower($request->input('username')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detikTersisa = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->with('error', "Terlalu banyak percobaan login gagal (maksimal 5 kali). Silakan coba lagi dalam {$detikTersisa} detik.");
        }

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($throttleKey, 60);
            $sisaPercobaan = max(0, 5 - RateLimiter::attempts($throttleKey));

            $pesanError = $sisaPercobaan > 0
                ? "Username atau password salah. Sisa percobaan login: {$sisaPercobaan} kali."
                : "Username atau password salah. Akses login dibatasi sementara selama 60 detik karena 5 kali gagal.";

            return back()
                ->withInput($request->only('username'))
                ->with('error', $pesanError);
        }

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