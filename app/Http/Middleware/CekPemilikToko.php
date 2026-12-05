<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekPemilikToko
{
    // Batas waktu tidak aktif: 30 menit (30 x 60 = 1800 detik)
    private const TIMEOUT_DETIK = 1800;

    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('warning', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $lastActivity = $request->session()->get('last_activity');

        if ($lastActivity && (time() - $lastActivity > self::TIMEOUT_DETIK)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('warning', 'Sesi Anda berakhir otomatis karena tidak ada aktivitas selama 30 menit. Silakan masuk kembali.');
        }

        // Perbarui waktu aktivitas terakhir setiap kali pengguna membuka halaman
        $request->session()->put('last_activity', time());

        return $next($request);
    }
}