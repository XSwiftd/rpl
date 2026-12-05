<?php

namespace App\Http\Controllers;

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
        $cari = trim((string) $request->input('cari', ''));

        $produkMenipis = Produk::milikToko($idToko)
            ->stokMenipis()
            ->with('kategori')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where('nama_produk', 'like', '%' . $cari . '%');
            })
            ->orderByRaw('(stok_saat_ini - stok_minimum) ASC')
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        $totalProdukMenipis = Produk::milikToko($idToko)
            ->stokMenipis()
            ->count();

        $totalStokHabis = Produk::milikToko($idToko)
            ->stokMenipis()
            ->where('stok_saat_ini', '<=', 0)
            ->count();

        return view('stok_menipis.index', compact(
            'produkMenipis',
            'cari',
            'totalProdukMenipis',
            'totalStokHabis'
        ));
    }
}