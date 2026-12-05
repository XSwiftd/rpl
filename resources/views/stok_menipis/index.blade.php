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
        Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp ' . number_format((float) ($expression), 0, ',', '.'); ?>";
        });

        Blade::directive('tanggal', function ($expression) {
            return "<?php echo ($expression) ? \Carbon\Carbon::parse($expression)->translatedFormat('d M Y') : '-'; ?>";
        });

        Blade::directive('tanggalWaktu', function ($expression) {
            return "<?php echo ($expression) ? \Carbon\Carbon::parse($expression)->translatedFormat('d M Y, H:i') : '-'; ?>";
        });

        // Membagikan jumlah produk stok menipis milik toko aktif ke layout utama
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