<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokMenipisController extends Controller
{
    private function idTokoAktif(): int
    {
        return (int) Auth::user()->id_toko;
    }

    public function index(Request $request)
    {
        $idToko = $this->idTokoAktif();
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        // Ringkasan kondisi stok seluruh toko (tidak terpengaruh filter tabel)
        $outOfStockCount = Produk::milikToko($idToko)
            ->stokMenipis()
            ->where('stok_saat_ini', '<=', 0)
            ->count();

        $warningStockCount = Produk::milikToko($idToko)
            ->stokMenipis()
            ->where('stok_saat_ini', '>', 0)
            ->count();

        $totalLowStockCount = $outOfStockCount + $warningStockCount;

        $products = Produk::milikToko($idToko)
            ->stokMenipis()
            ->with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('id_kategori', $categoryId);
            })
            ->when($status === 'out', function ($query) {
                $query->where('stok_saat_ini', '<=', 0);
            })
            ->when($status === 'warning', function ($query) {
                $query->where('stok_saat_ini', '>', 0);
            })
            // Prioritaskan produk stok habis (0) di paling atas, lalu selisih kekurangan terbesar
            ->orderByRaw('CASE WHEN stok_saat_ini <= 0 THEN 0 ELSE 1 END ASC')
            ->orderByRaw('(CAST(stok_minimum AS SIGNED) - CAST(stok_saat_ini AS SIGNED)) DESC')
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        $categories = Kategori::milikToko($idToko)
            ->orderBy('nama_kategori')
            ->get();

        // Alias nama variabel lama agar tetap kompatibel
        $produkMenipis = $products;
        $cari = $search;
        $totalProdukMenipis = $totalLowStockCount;
        $totalStokHabis = $outOfStockCount;

        return view('stok_menipis.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status',
            'outOfStockCount',
            'warningStockCount',
            'totalLowStockCount',
            'produkMenipis',
            'cari',
            'totalProdukMenipis',
            'totalStokHabis'
        ));
    }
}
