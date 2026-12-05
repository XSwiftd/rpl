<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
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
        $transaksiHariIni = Transaksi::milikToko($idToko)
            ->whereDate('tanggal_transaksi', today())
            ->count();

        return view('dashboard.index', compact(
            'toko',
            'totalKategori',
            'totalProduk',
            'jumlahStokMenipis',
            'transaksiHariIni'
        ));
    }
}