<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Utang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $toko = Auth::user();
        $idToko = $toko->id_toko;

        // Seluruh query dibatasi berdasarkan id_toko yang sedang login
        $totalKategori = Kategori::milikToko($idToko)->count();
        $totalProduk = Produk::milikToko($idToko)->count();
        $jumlahStokMenipis = Produk::milikToko($idToko)->stokMenipis()->count();

        $todayTransactionsQuery = Transaksi::milikToko($idToko)
            ->whereDate('tanggal_transaksi', today());

        $transaksiHariIni = (int) (clone $todayTransactionsQuery)->count();
        $todaySalesTotal = (float) (clone $todayTransactionsQuery)->sum('total_bayar');

        // Total sisa utang pelanggan yang belum lunas
        $unpaidDebtTotal = (float) Utang::milikToko($idToko)
            ->where('status_utang', 'Belum Lunas')
            ->sum('jumlah_utang');

        // 5 Transaksi terbaru untuk pemantauan cepat di Dashboard
        $recentTransactions = Transaksi::milikToko($idToko)
            ->with('pelanggan')
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id_transaksi')
            ->limit(5)
            ->get();

        // Daftar maksimal 5 Produk Stok Menipis untuk peringatan cepat
        $lowStockProducts = Produk::milikToko($idToko)
            ->stokMenipis()
            ->with('kategori')
            ->orderBy('stok_saat_ini')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'toko',
            'totalKategori',
            'totalProduk',
            'jumlahStokMenipis',
            'transaksiHariIni',
            'todaySalesTotal',
            'unpaidDebtTotal',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
