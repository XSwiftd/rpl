<?php

namespace App\Providers;

use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mengatur bahasa tanggal Carbon ke Bahasa Indonesia
        Carbon::setLocale('id');

        // Menggunakan gaya paginasi Bootstrap 5
        Paginator::useBootstrapFive();

        // Directive Blade untuk format mata uang Rupiah: @rupiah(15000) -> Rp 15.000
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp ' . number_format((float) ($expression), 0, ',', '.'); ?>";
        });

        // Directive Blade untuk format tanggal Indonesia: @tanggal($tgl) -> 05 Des 2026
        Blade::directive('tanggal', function ($expression) {
            return "<?php echo ($expression) ? \Carbon\Carbon::parse($expression)->translatedFormat('d M Y') : '-'; ?>";
        });

        // Directive Blade untuk tanggal & jam: @tanggalWaktu($tgl) -> 05 Des 2026, 13:30
        Blade::directive('tanggalWaktu', function ($expression) {
            return "<?php echo ($expression) ? \Carbon\Carbon::parse($expression)->translatedFormat('d M Y, H:i') : '-'; ?>";
        });

        // Kirim jumlah produk stok menipis/habis ke layout utama untuk badge notifikasi sidebar
        View::composer('layouts.app', function ($view) {
            $jumlahStokMenipisSidebar = 0;

            if (Auth::check() && Auth::user()->id_toko) {
                $jumlahStokMenipisSidebar = Produk::milikToko((int) Auth::user()->id_toko)
                    ->stokMenipis()
                    ->count();
            }

            $view->with('jumlahStokMenipisSidebar', $jumlahStokMenipisSidebar);
        });
    }
}
